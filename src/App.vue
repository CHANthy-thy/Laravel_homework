<script setup>
import {ref} from "vue";
import StudentList from "./componets/StudentList.vue";
import StudentDetail from "./componets/StudentDetail.vue";

const students = ref([
  {
    id:1,
  name: "thy",
  age:20,
  major: "Web",
  images: "",
  },
  {
    id:2,
  name: "chan",
  age:20,
  major: "Teacher",
  images: ""
  },
  {
    id:3,
  name: "chanthy",
  age:20,
  major: "Army",
  images: ""
  },
  {
    id:2,
  name: "thychan",
  age:20,
  major: "Player",
  images: ""
  },

]);
const selectedStudent = ref(null);

function showDetail() {
  selectedStudent.value = students;
}
function closeDetail() {
  selectedStudent.value = null;
}
</script>

<template>
  <h1>Student Directory</h1>
  <StudentList
  :students ="students"
  @view-detail="showDetail"
  />
  <StudentDetail
  v-if="selectedStudent"
  :student="selectedStudent"
  @close="closeDetail"
  />
</template>