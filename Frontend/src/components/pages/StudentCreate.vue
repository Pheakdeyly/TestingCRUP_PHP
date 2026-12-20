<script setup lang="ts">
import { reactive } from 'vue'
import type { Student } from '../../types'

defineEmits<{ save: [student: Omit<Student, 'id' | 'joined'>]; cancel: [] }>()
const form = reactive({
  name: '', email: '', phone: '', course: '', year: 'Year 1',
  status: 'Active' as Student['status'], balance: 0,
})
</script>

<template>
  <section class="mx-auto max-w-230">
    <div class="mb-6"><button class="mb-3 text-xs font-medium text-[#718078] hover:text-[#34583d]" @click="$emit('cancel')">← Back to students</button><h2 class="text-xl font-semibold text-[#253a2e]">Add a new student</h2><p class="mt-1 text-xs text-[#89948c]">Enter the student’s details to create a campus profile.</p></div>
    <form class="overflow-hidden rounded-2xl border border-[#e7ebe4] bg-white" @submit.prevent="$emit('save', { ...form })">
      <div class="border-b border-[#eef0ec] px-5 py-4 md:px-7"><h3 class="text-sm font-semibold text-[#34463a]">Personal information</h3><p class="mt-1 text-[11px] text-[#98a199]">Basic contact details and enrollment info</p></div>
      <div class="grid gap-x-5 gap-y-5 p-5 md:grid-cols-2 md:p-7">
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Full name <span class="text-[#bc725f]">*</span><input v-model.trim="form.name" required maxlength="100" placeholder="e.g. Alex Morgan" class="h-11 rounded-xl border border-[#e4e9e1] px-3 text-xs font-normal text-[#34463a] outline-none placeholder:text-[#b0b8b0] focus:border-[#91aa92]" /></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Email address <span class="text-[#bc725f]">*</span><input v-model.trim="form.email" type="email" required maxlength="160" placeholder="student@email.com" class="h-11 rounded-xl border border-[#e4e9e1] px-3 text-xs font-normal text-[#34463a] outline-none placeholder:text-[#b0b8b0] focus:border-[#91aa92]" /></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Phone number<input v-model.trim="form.phone" type="tel" maxlength="30" placeholder="+1 (555) 000-0000" class="h-11 rounded-xl border border-[#e4e9e1] px-3 text-xs font-normal text-[#34463a] outline-none placeholder:text-[#b0b8b0] focus:border-[#91aa92]" /></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Course <span class="text-[#bc725f]">*</span><select v-model="form.course" required class="h-11 rounded-xl border border-[#e4e9e1] bg-white px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]"><option disabled value="">Select a course</option><option>Computer Science</option><option>Visual Design</option><option>Business Admin</option><option>Marketing</option></select></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Academic year<select v-model="form.year" class="h-11 rounded-xl border border-[#e4e9e1] bg-white px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]"><option>Year 1</option><option>Year 2</option><option>Year 3</option><option>Year 4</option></select></label>
        <label class="grid gap-2 text-xs font-medium text-[#59685e]">Enrollment status<select v-model="form.status" class="h-11 rounded-xl border border-[#e4e9e1] bg-white px-3 text-xs font-normal text-[#34463a] outline-none focus:border-[#91aa92]"><option>Active</option><option>Pending</option><option>Inactive</option></select></label>
      </div>
      <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#eef0ec] bg-[#fbfcfa] px-5 py-4 md:px-7"><p class="text-[10px] text-[#98a199]"><span class="text-[#bc725f]">*</span> Required fields</p><div class="flex gap-2"><button type="button" class="rounded-xl border border-[#e2e8e0] px-4 py-2.5 text-xs font-medium text-[#65736a] hover:bg-white" @click="$emit('cancel')">Cancel</button><button type="submit" class="rounded-xl bg-[#1d4432] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#28583f]">Create student</button></div></div>
    </form>
  </section>
</template>
