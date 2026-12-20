<script setup lang="ts">
import { computed } from 'vue'
import type { AppPage, Student } from '../../types'

const props = defineProps<{ students: Student[] }>()
defineEmits<{ navigate: [page: AppPage]; create: []; edit: [student: Student] }>()
const activeStudents = computed(() => props.students.filter((student) => student.status === 'Active').length)
const outstanding = computed(() => props.students.reduce((total, student) => total + student.balance, 0))
const initials = (name: string) => name.split(' ').map((part) => part[0]).slice(0, 2).join('')
const colors = ['bg-[#e2e8d8] text-[#52704e]', 'bg-[#f3e5d6] text-[#9c7050]', 'bg-[#e2e5f1] text-[#626c9a]', 'bg-[#f2dedc] text-[#a66b68]']
</script>

<template>
  <section class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm text-[#738078]">{{ new Intl.DateTimeFormat('en', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' }).format(new Date()) }}</p>
        <h2 class="font-display mt-1 text-[30px] leading-tight text-[#20372b]">Good morning, Jordan <span>✦</span></h2>
        <p class="mt-2 text-sm text-[#89948c]">Here’s what’s happening across your campus today.</p>
      </div>
      <button class="flex items-center gap-2 rounded-xl bg-[#1d4432] px-4 py-3 text-xs font-semibold text-white shadow-sm transition hover:bg-[#28583f]" @click="$emit('create')">
        <span class="text-base leading-none">+</span> Add a student
      </button>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
      <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5">
        <div class="flex items-center justify-between"><span class="text-xs font-medium text-[#78847b]">Total students</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#edf3e9] text-[#55724f]">♧</span></div>
        <div class="mt-4 flex items-end justify-between"><strong class="text-[30px] font-semibold tracking-tight text-[#20372b]">{{ students.length.toLocaleString() }}</strong><span class="mb-1 rounded-full bg-[#edf5eb] px-2 py-1 text-[10px] font-semibold text-[#628354]">↑ 8.2%</span></div>
        <p class="mt-1 text-[11px] text-[#98a199]">Compared to last semester</p>
      </article>
      <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5">
        <div class="flex items-center justify-between"><span class="text-xs font-medium text-[#78847b]">Active students</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#edf3e9] text-[#55724f]">✓</span></div>
        <div class="mt-4 flex items-end justify-between"><strong class="text-[30px] font-semibold tracking-tight text-[#20372b]">{{ activeStudents }}</strong><span class="mb-1 rounded-full bg-[#edf5eb] px-2 py-1 text-[10px] font-semibold text-[#628354]">↑ 5.4%</span></div>
        <p class="mt-1 text-[11px] text-[#98a199]">Currently enrolled</p>
      </article>
      <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5">
        <div class="flex items-center justify-between"><span class="text-xs font-medium text-[#78847b]">Fee collection</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f7efe4] text-[#a27a45]">$</span></div>
        <div class="mt-4 flex items-end justify-between"><strong class="text-[30px] font-semibold tracking-tight text-[#20372b]">$24,580</strong><span class="mb-1 rounded-full bg-[#edf5eb] px-2 py-1 text-[10px] font-semibold text-[#628354]">↑ 12.8%</span></div>
        <p class="mt-1 text-[11px] text-[#98a199]">Collected this semester</p>
      </article>
      <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5">
        <div class="flex items-center justify-between"><span class="text-xs font-medium text-[#78847b]">Outstanding fees</span><span class="grid h-9 w-9 place-items-center rounded-xl bg-[#f8ece8] text-[#b26e5d]">!</span></div>
        <div class="mt-4 flex items-end justify-between"><strong class="text-[30px] font-semibold tracking-tight text-[#20372b]">${{ outstanding.toLocaleString() }}</strong><span class="mb-1 rounded-full bg-[#fbefeb] px-2 py-1 text-[10px] font-semibold text-[#b57562]">Needs attention</span></div>
        <p class="mt-1 text-[11px] text-[#98a199]">Across {{ students.filter((s) => s.balance > 0).length }} students</p>
      </article>
    </div>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(280px,.85fr)]">
      <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5 md:p-6">
        <div class="flex items-start justify-between">
          <div><h3 class="text-sm font-semibold text-[#273b30]">Enrollment overview</h3><p class="mt-1 text-[11px] text-[#98a199]">Student enrollment throughout the year</p></div>
          <button class="rounded-lg border border-[#e8ece6] px-3 py-2 text-[10px] font-medium text-[#66736a]">This year⌄</button>
        </div>
        <div class="mt-7 flex h-48.75 gap-3">
          <div class="flex flex-col justify-between pb-6 text-[9px] text-[#a1aaa2]"><span>400</span><span>300</span><span>200</span><span>100</span><span>0</span></div>
          <div class="relative flex flex-1 items-end justify-around border-b border-l border-[#eef0ec] pb-0">
            <div class="absolute inset-0 flex flex-col justify-between pb-6"><i v-for="line in 4" :key="line" class="border-t border-dashed border-[#edf0eb]"></i></div>
            <div v-for="(month, index) in [{label:'Jan',value:42},{label:'Feb',value:55},{label:'Mar',value:47},{label:'Apr',value:68},{label:'May',value:60},{label:'Jun',value:80},{label:'Jul',value:72},{label:'Aug',value:93},{label:'Sep',value:83},{label:'Oct',value:67},{label:'Nov',value:55},{label:'Dec',value:42}]" :key="month.label" class="z-1 flex h-full w-[5.5%] flex-col items-center justify-end">
              <span class="mb-2 w-full rounded-t-md bg-[#8da990] transition hover:bg-[#446d50]" :class="index === 7 ? 'bg-[#34583d]!' : ''" :style="{ height: `${month.value}%` }"></span><small class="absolute -bottom-5 text-[9px] text-[#98a199]">{{ month.label }}</small>
            </div>
          </div>
        </div>
      </article>

      <article class="rounded-2xl border border-[#e7ebe4] bg-white p-5 md:p-6">
        <div class="flex items-start justify-between"><div><h3 class="text-sm font-semibold text-[#273b30]">Students by course</h3><p class="mt-1 text-[11px] text-[#98a199]">Enrollment distribution</p></div><button class="text-[#87938a]" aria-label="More options">···</button></div>
        <div class="mt-6 flex items-center justify-center">
          <div class="grid h-36.25 w-36.25 place-items-center rounded-full" style="background: conic-gradient(#2c5139 0 34%, #789576 34% 59%, #becdaa 59% 77%, #e5c7a6 77% 89%, #e8ece4 89% 100%)">
            <div class="grid h-24 w-24 place-items-center rounded-full bg-white text-center"><div><strong class="block text-2xl text-[#263b2f]">{{ students.length }}</strong><small class="text-[9px] text-[#929d94]">Students</small></div></div>
          </div>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-x-3 gap-y-2.5">
          <div v-for="(course, index) in [{label:'Computer science',color:'bg-[#2c5139]'},{label:'Visual design',color:'bg-[#789576]'},{label:'Business admin',color:'bg-[#becdaa]'},{label:'Marketing',color:'bg-[#e5c7a6]'}]" :key="course.label" class="flex items-center gap-2 text-[10px] text-[#78847b]"><span class="h-2 w-2 rounded-full" :class="course.color"></span><span class="truncate">{{ course.label }}</span><b class="ml-auto font-medium text-[#4c5d52]">{{ students.filter((s) => s.course.toLowerCase() === course.label.toLowerCase()).length }}</b></div>
        </div>
      </article>
    </div>

    <article class="overflow-hidden rounded-2xl border border-[#e7ebe4] bg-white">
      <div class="flex items-center justify-between px-5 py-5 md:px-6"><div><h3 class="text-sm font-semibold text-[#273b30]">Recently enrolled</h3><p class="mt-1 text-[11px] text-[#98a199]">The latest additions to your campus</p></div><button class="text-xs font-semibold text-[#486a4f] hover:underline" @click="$emit('navigate', 'students')">View all students →</button></div>
      <div class="overflow-x-auto">
        <table class="w-full min-w-155 text-left">
          <thead class="border-y border-[#eef0ec] bg-[#fafbf9] text-[10px] font-medium text-[#98a199]"><tr><th class="px-6 py-3">STUDENT</th><th class="px-4 py-3">COURSE</th><th class="px-4 py-3">YEAR</th><th class="px-4 py-3">STATUS</th><th class="px-6 py-3 text-right">FEE BALANCE</th></tr></thead>
          <tbody><tr v-for="(student, index) in students.slice(0, 4)" :key="student.id" class="border-b border-[#f0f2ee] last:border-0">
            <td class="px-6 py-3.5"><div class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-full text-[10px] font-semibold" :class="colors[index % colors.length]">{{ initials(student.name) }}</span><div><strong class="block text-xs font-semibold text-[#34463a]">{{ student.name }}</strong><small class="text-[10px] text-[#99a39b]">{{ student.email }}</small></div></div></td>
            <td class="px-4 py-3.5 text-xs text-[#66746a]">{{ student.course }}</td><td class="px-4 py-3.5 text-xs text-[#66746a]">{{ student.year }}</td>
            <td class="px-4 py-3.5"><span class="rounded-full px-2.5 py-1 text-[10px] font-medium" :class="student.status === 'Active' ? 'bg-[#edf4eb] text-[#5b7a56]' : 'bg-[#fbf1e4] text-[#a3783e]'">{{ student.status }}</span></td>
            <td class="px-6 py-3.5 text-right text-xs font-semibold text-[#435349]">${{ student.balance.toLocaleString() }}</td>
          </tr></tbody>
        </table>
      </div>
    </article>
  </section>
</template>
