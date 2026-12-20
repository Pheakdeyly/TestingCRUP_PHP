<script setup lang="ts">
import { reactive, watch } from 'vue'
import type { Student } from '../../types'

const props = defineProps<{ student: Student }>()
defineEmits<{ save: [student: Student]; cancel: [] }>()
const form = reactive<Student>({ ...props.student })
watch(() => props.student, (student) => Object.assign(form, student), { deep: true })
</script>

<template>
  <section class="mx-auto max-w-230">
    <div class="mb-6"><button class="mb-3 text-xs font-medium text-[#718078] hover:text-[#34583d]" @click="$emit('cancel')">← Back to students</button><h2 class="text-xl font-semibold text-[#253a2e]">Edit student profile</h2><p class="mt-1 text-xs text-[#89948c]">Update contact information and enrollment details for {{ student.name }}.</p></div>
    <form class="overflow-hidden rounded-2xl border border-[#e7ebe4] bg-white" @submit.prevent="$emit('save', { ...form })">
      <div class="flex items-center gap-3 border-b border-[#eef0ec] px-5 py-4 md:px-7"><span class="grid h-10 w-10 place-items-center rounded-full bg-[#e2e8d8] text-xs font-semibold text-[#52704e]">{{ student.name.split(' ').map((part) => part[0]).slice(0, 2).join('') }}</span><div><h3 class="text-sm font-semibold text-[#34463a]">{{ student.name }}</h3><p class="mt-1 text-[11px] text-[#98a199]">{{ student.id }} · Joined {{ student.joined }}</p></div></div>
      <div class="grid gap-x-5 gap-y-5 p-5 md:grid-cols-2 md:p-7">
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Full name <span class="text-[#bc725f]">*</span><input v-model.trim="form.name" required maxlength="100" class="h-11 rounded-xl border border-[#e4e9e1] px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]" /></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Email address <span class="text-[#bc725f]">*</span><input v-model.trim="form.email" type="email" required maxlength="160" class="h-11 rounded-xl border border-[#e4e9e1] px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]" /></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Phone number<input v-model.trim="form.phone" type="tel" maxlength="30" class="h-11 rounded-xl border border-[#e4e9e1] px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]" /></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Course<select v-model="form.course" required class="h-11 rounded-xl border border-[#e4e9e1] bg-white px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]"><option>Computer Science</option><option>Visual Design</option><option>Business Admin</option><option>Marketing</option></select></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Academic year<select v-model="form.year" class="h-11 rounded-xl border border-[#e4e9e1] bg-white px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]"><option>Year 1</option><option>Year 2</option><option>Year 3</option><option>Year 4</option></select></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Enrollment status<select v-model="form.status" class="h-11 rounded-xl border border-[#e4e9e1] bg-white px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]"><option>Active</option><option>Pending</option><option>Inactive</option></select></label>
      </div>
      <div class="flex items-center justify-between border-t border-[#eef0ec] bg-[#fbfcfa] px-5 py-4 md:px-7"><p class="text-[10px] text-[#98a199]">Student ID <strong class="ml-1 font-medium text-[#66746a]">{{ student.id }}</strong></p><div class="flex gap-2"><button type="button" class="rounded-xl border border-[#e2e8e0] px-4 py-2.5 text-xs font-medium text-[#65736a] hover:bg-white" @click="$emit('cancel')">Cancel</button><button type="submit" class="rounded-xl bg-[#1d4432] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#28583f]">Save changes</button></div></div>
    </form>
  </section>
</template>
