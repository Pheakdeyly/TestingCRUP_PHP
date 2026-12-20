<script setup lang="ts">
import { computed, ref } from 'vue'
import type { Student } from '../../types'

const props = defineProps<{ students: Student[]; selectedStudentId?: string }>()
const emit = defineEmits<{ complete: [studentId: string, amount: number]; cancel: [] }>()
const studentId = ref(props.selectedStudentId ?? props.students.find((student) => student.balance > 0)?.id ?? props.students[0]?.id ?? '')
const paymentMethod = ref('Card')
const amountInput = ref('')
const error = ref('')
const student = computed(() => props.students.find((item) => item.id === studentId.value))
const enteredAmount = computed(() => Number(amountInput.value) || 0)
const amount = computed(() => enteredAmount.value)
const remaining = computed(() => Math.max(0, (student.value?.balance ?? 0) - amount.value))

function submitPayment() {
  if (!student.value) {
    error.value = 'Select a student before recording a payment.'
    return
  }
  if (enteredAmount.value <= 0) {
    error.value = 'Enter a payment amount greater than zero.'
    return
  }
  if (enteredAmount.value > student.value.balance) {
    error.value = 'Payment cannot exceed the outstanding balance.'
    return
  }
  error.value = ''
  emit('complete', student.value.id, enteredAmount.value)
}
</script>

<template>
  <section class="mx-auto max-w-280">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
      <div><p class="text-sm text-[#849087]">Record tuition and campus fee payments.</p><h2 class="mt-1 text-[22px] font-semibold text-[#253a2e]">Fee collection</h2></div>
      <button class="text-xs font-medium text-[#718078] hover:text-[#34583d]" @click="$emit('cancel')">← Back to students</button>
    </div>
    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1.35fr)_minmax(320px,.8fr)]">
      <div class="space-y-5">
        <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5 md:p-6">
          <div class="mb-5 flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#edf3e9] text-sm text-[#55724f]">01</span><div><h3 class="text-sm font-semibold text-[#34463a]">Student details</h3><p class="mt-1 text-[11px] text-[#98a199]">Find the student making a payment</p></div></div>
          <label class="grid gap-2 text-xs font-medium text-[#59685e]">Select student<select v-model="studentId" class="h-12 rounded-xl border border-[#e4e9e1] bg-white px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]" @change="amountInput = ''; error = ''"><option disabled value="">Choose a student</option><option v-for="person in students" :key="person.id" :value="person.id">{{ person.name }} · {{ person.id }}</option></select></label>
          <div v-if="student" class="mt-4 flex items-center gap-3 rounded-xl bg-[#f7f9f5] p-3.5">
            <span class="grid h-11 w-11 place-items-center rounded-full bg-[#e2e8d8] text-xs font-semibold text-[#52704e]">{{ student.name.split(' ').map((part) => part[0]).slice(0, 2).join('') }}</span>
            <div class="min-w-0 flex-1"><strong class="block text-xs font-semibold text-[#34463a]">{{ student.name }}</strong><small class="mt-1 block text-[10px] text-[#89948c]">{{ student.course }} <span class="mx-1">·</span> {{ student.year }}</small></div>
            <div class="text-right"><small class="block text-[9px] text-[#98a199]">OUTSTANDING</small><strong class="mt-1 block text-sm text-[#b2765e]">${{ student.balance.toLocaleString() }}</strong></div>
          </div>
        </article>

        <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5 md:p-6">
          <div class="mb-5 flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#edf3e9] text-sm text-[#55724f]">02</span><div><h3 class="text-sm font-semibold text-[#34463a]">Payment details</h3><p class="mt-1 text-[11px] text-[#98a199]">Enter the amount and payment method</p></div></div>
          <label class="grid gap-2 text-xs font-medium text-[#59685e]">Payment amount
            <div class="flex h-12 items-center rounded-xl border border-[#e4e9e1] px-3 focus-within:border-[#91aa92]"><span class="mr-2 text-sm text-[#849087]">$</span><input v-model="amountInput" type="number" min="0.01" :max="student?.balance ?? 0" step="0.01" inputmode="decimal" placeholder="0.00" class="w-full bg-transparent text-sm text-[#34463a] outline-none placeholder:text-[#b0b8b0]" @input="error = ''" /><button type="button" class="text-[10px] font-semibold text-[#55724f] hover:underline" @click="amountInput = String(student?.balance ?? 0)">Pay in full</button></div>
          </label>
          <p v-if="student && student.balance === 0" class="mt-2 text-[10px] text-[#69845f]">This student has no outstanding balance.</p>
          <div class="mt-5"><p class="mb-2 text-xs font-medium text-[#59685e]">Payment method</p><div class="grid grid-cols-3 gap-2">
            <button v-for="method in [{ name: 'Card', icon: '▣' }, { name: 'Cash', icon: '$' }, { name: 'Bank transfer', icon: '⇄' }]" :key="method.name" type="button" class="flex min-h-18 flex-col items-center justify-center gap-2 rounded-xl border text-[10px] font-medium transition" :class="paymentMethod === method.name ? 'border-[#6e8d70] bg-[#f2f6ef] text-[#355b3d]' : 'border-[#e8ece6] text-[#78847b] hover:bg-[#fafbf9]'" @click="paymentMethod = method.name"><span class="text-lg">{{ method.icon }}</span>{{ method.name }}</button>
          </div></div>
          <p v-if="error" role="alert" class="mt-4 rounded-lg bg-[#fbefeb] px-3 py-2 text-[11px] text-[#a75f50]">{{ error }}</p>
        </article>
      </div>

      <article class="overflow-hidden rounded-2xl border border-[#e7ebe4] bg-white">
        <div class="border-b border-[#eef0ec] p-5"><h3 class="text-sm font-semibold text-[#34463a]">Payment summary</h3><p class="mt-1 text-[11px] text-[#98a199]">Review before completing the payment</p></div>
        <div class="space-y-4 p-5">
          <div class="flex justify-between gap-3 text-xs"><span class="text-[#859087]">Student</span><strong class="text-right font-medium text-[#45564b]">{{ student?.name ?? 'Select a student' }}</strong></div>
          <div class="flex justify-between gap-3 text-xs"><span class="text-[#859087]">Student ID</span><strong class="font-medium text-[#45564b]">{{ student?.id ?? '—' }}</strong></div>
          <div class="flex justify-between gap-3 text-xs"><span class="text-[#859087]">Payment method</span><strong class="font-medium text-[#45564b]">{{ paymentMethod }}</strong></div>
          <div class="border-t border-dashed border-[#dfe5de] pt-4"><div class="flex justify-between text-xs"><span class="text-[#859087]">Amount paid</span><strong class="font-semibold text-[#45564b]">${{ amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}</strong></div><div class="mt-3 flex justify-between text-xs"><span class="text-[#859087]">Remaining balance</span><strong class="font-medium text-[#45564b]">${{ remaining.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}</strong></div></div>
          <div class="rounded-xl bg-[#f6f8f4] p-3 text-[10px] leading-5 text-[#859087]">A payment receipt will be available once this payment is recorded.</div>
          <button :disabled="!student || amount <= 0 || amount > student.balance || student.balance === 0" class="flex h-12 w-full items-center justify-between rounded-xl bg-[#1d4432] px-4 text-xs font-semibold text-white transition hover:bg-[#28583f] disabled:cursor-not-allowed disabled:opacity-45" @click="submitPayment"><span>Record payment</span><span>${{ amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }} →</span></button>
          <p class="text-center text-[9px] text-[#a0a9a1]">Payment is recorded in this session.</p>
        </div>
      </article>
    </div>
  </section>
</template>
