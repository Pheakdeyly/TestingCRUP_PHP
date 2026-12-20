<script setup lang="ts">
import { computed, ref } from 'vue'
import type { Student } from '../../types'

const props = defineProps<{ students: Student[] }>()
defineEmits<{ create: []; edit: [student: Student]; pay: [student: Student] }>()
const search = ref('')
const status = ref('All students')
const filteredStudents = computed(() => props.students.filter((student) => {
  const query = search.value.trim().toLowerCase()
  return (!query || `${student.name} ${student.id} ${student.email} ${student.course}`.toLowerCase().includes(query))
    && (status.value === 'All students' || student.status === status.value)
}))
const initials = (name: string) => name.split(' ').map((part) => part[0]).slice(0, 2).join('')
const colors = ['bg-[#e2e8d8] text-[#52704e]', 'bg-[#f3e5d6] text-[#9c7050]', 'bg-[#e2e5f1] text-[#626c9a]', 'bg-[#f2dedc] text-[#a66b68]']
</script>

<template>
  <section class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div><p class="text-sm text-[#849087]">Keep track of everyone in your campus community.</p><h2 class="mt-1 text-[22px] font-semibold text-[#253a2e]">All students <span class="ml-1 rounded-full bg-[#e9eee6] px-2 py-1 align-middle text-[10px] font-medium text-[#748074]">{{ students.length }}</span></h2></div>
      <button class="flex items-center gap-2 rounded-xl bg-[#1d4432] px-4 py-3 text-xs font-semibold text-white hover:bg-[#28583f]" @click="$emit('create')"><span class="text-base leading-none">+</span> Add student</button>
    </div>
    <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-[#e7ebe4] bg-white p-4">
      <label class="flex h-10 min-w-55 flex-1 items-center gap-2 rounded-xl border border-[#e7ebe4] px-3 text-[#87938a] focus-within:border-[#92aa91]">
        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4 4" stroke-linecap="round"/></svg>
        <input v-model="search" class="w-full bg-transparent text-xs text-[#34463a] outline-none placeholder:text-[#a3aca4]" placeholder="Search name, ID, email or course" />
      </label>
      <select v-model="status" class="h-10 rounded-xl border border-[#e7ebe4] bg-white px-3 text-xs text-[#536258] outline-none"><option>All students</option><option>Active</option><option>Pending</option><option>Inactive</option></select>
      <button class="flex h-10 items-center gap-2 rounded-xl border border-[#e7ebe4] px-3 text-xs font-medium text-[#536258] hover:bg-[#f8faf7]">
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5h16M7 12h10m-7 7h4" stroke-linecap="round"/></svg> Filters
      </button>
      <button class="h-10 rounded-xl border border-[#e7ebe4] px-3 text-xs font-medium text-[#536258] hover:bg-[#f8faf7]">Export ↓</button>
    </div>
    <article class="overflow-hidden rounded-2xl border border-[#e7ebe4] bg-white">
      <div class="flex items-center justify-between border-b border-[#eef0ec] px-5 py-4"><div><h3 class="text-sm font-semibold text-[#273b30]">Student directory</h3><p class="mt-1 text-[11px] text-[#98a199]">A complete list of enrolled students</p></div><button class="text-[11px] font-medium text-[#839087]">Last updated just now</button></div>
      <div class="overflow-x-auto">
        <table class="w-full min-w-207.5 text-left">
          <thead class="bg-[#fafbf9] text-[10px] font-semibold tracking-wide text-[#98a199]"><tr><th class="px-5 py-3"><input type="checkbox" aria-label="Select all students" class="accent-[#315840]" /></th><th class="px-2 py-3">STUDENT</th><th class="px-3 py-3">STUDENT ID</th><th class="px-3 py-3">COURSE</th><th class="px-3 py-3">YEAR</th><th class="px-3 py-3">STATUS</th><th class="px-3 py-3 text-right">BALANCE</th><th class="px-5 py-3"></th></tr></thead>
          <tbody>
            <tr v-for="(student, index) in filteredStudents" :key="student.id" class="border-t border-[#f0f2ee] transition-colors hover:bg-[#fbfcfa]">
              <td class="px-5 py-3.5"><input type="checkbox" :aria-label="`Select ${student.name}`" class="accent-[#315840]" /></td>
              <td class="px-2 py-3.5"><div class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-full text-[10px] font-semibold" :class="colors[index % colors.length]">{{ initials(student.name) }}</span><div><strong class="block text-xs font-semibold text-[#34463a]">{{ student.name }}</strong><small class="text-[10px] text-[#99a39b]">{{ student.email }}</small></div></div></td>
              <td class="px-3 py-3.5 text-xs text-[#768279]">{{ student.id }}</td><td class="px-3 py-3.5 text-xs text-[#59685e]">{{ student.course }}</td><td class="px-3 py-3.5 text-xs text-[#768279]">{{ student.year }}</td>
              <td class="px-3 py-3.5"><span class="rounded-full px-2.5 py-1 text-[10px] font-medium" :class="student.status === 'Active' ? 'bg-[#edf4eb] text-[#5b7a56]' : student.status === 'Pending' ? 'bg-[#fbf1e4] text-[#a3783e]' : 'bg-[#f0f1ef] text-[#7b837c]'">{{ student.status }}</span></td>
              <td class="px-3 py-3.5 text-right text-xs font-medium text-[#506055]">${{ student.balance.toLocaleString() }}</td>
              <td class="px-5 py-3.5"><div class="flex justify-end gap-1"><button v-if="student.balance > 0" class="rounded-lg px-2 py-1.5 text-[10px] font-semibold text-[#47694d] hover:bg-[#edf4eb]" @click="$emit('pay', student)">Collect</button><button class="rounded-lg px-2 py-1.5 text-[10px] font-semibold text-[#738078] hover:bg-[#f0f3ee]" @click="$emit('edit', student)">Edit</button></div></td>
            </tr>
            <tr v-if="filteredStudents.length === 0"><td colspan="8" class="px-5 py-14 text-center"><span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-[#f0f4ed] text-[#789078]">⌕</span><strong class="mt-3 block text-sm text-[#34463a]">No students found</strong><p class="mt-1 text-xs text-[#98a199]">Try changing your search or filters.</p></td></tr>
          </tbody>
        </table>
      </div>
      <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#eef0ec] px-5 py-3.5"><small class="text-[11px] text-[#89948c]">Showing {{ filteredStudents.length }} of {{ students.length }} students</small><div class="flex gap-2"><button disabled class="rounded-lg border border-[#e7ebe4] px-3 py-2 text-[10px] text-[#a9b0aa]">← Previous</button><button class="rounded-lg border border-[#e7ebe4] px-3 py-2 text-[10px] font-medium text-[#536258]">Next →</button></div></div>
    </article>
  </section>
</template>
