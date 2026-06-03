<template>

  <div class="container">

    <h1>💰 Personal Finance Tracker</h1>



    <!-- Add Transaction -->

    <div class="form">

      <input

        v-model="description"

        placeholder="Description"

      />



      <input

        v-model.number="amount"

        type="number"

        placeholder="Amount"

      />



      <select v-model="type">

        <option value="income">Income</option>

        <option value="expense">Expense</option>

      </select>



      <button @click="addTransaction">

        Add

      </button>

    </div>



    <!-- Budget -->

    <div class="budget-section">

      <label>Budget Limit</label>

      <input

        type="number"

        v-model.number="budgetLimit"

      />

    </div>



    <!-- Summary -->

    <div class="summary">

      <h3>Total Income: ${{ totalIncome }}</h3>

      <h3>Total Expenses: ${{ totalExpenses }}</h3>

      <h2>Balance: ${{ balance }}</h2>

      <h3>{{ budgetStatus }}</h3>

    </div>



    <!-- Progress Bar -->

    <div class="progress-container">

      <div

        class="progress-bar"

        :style="{ width: expensePercentage + '%' }"

      >

        {{ expensePercentage }}%

      </div>

    </div>



    <!-- Filter -->

    <div class="filter">

      <select v-model="filterType">

        <option value="all">All</option>

        <option value="income">Income</option>

        <option value="expense">Expense</option>

      </select>

    </div>



    <!-- Transactions -->

    <ul>

      <li

        v-for="transaction in filteredTransactions"

        :key="transaction.id"

      >

        {{ transaction.desc }}



        - ${{ transaction.amount }}



        <span :class="transaction.type">

          {{ transaction.type }}

        </span>



        <button @click="deleteTransaction(transaction.id)">

          Delete

        </button>

      </li>

    </ul>



    <button class="clear" @click="clearAll">

      Clear All

    </button>



    <!-- Category Summary -->

    <div class="summary-box">

      <h3>Category Summary</h3>



      <p>

        Income: ${{ categorySummary.income }}

      </p>



      <p>

        Expense: ${{ categorySummary.expense }}

      </p>

    </div>



    <!-- Notification Log -->

    <div class="log">

      <h3>Notifications</h3>



      <ul>

        <li

          v-for="(log,index) in notificationLog"

          :key="index"

        >

          {{ log }}

        </li>

      </ul>

    </div>

  </div>

</template>



<script setup>

import { ref, computed, watch } from "vue"



const description = ref("")

const amount = ref(0)

const type = ref("income")



const filterType = ref("all")



const budgetLimit = ref(1000)



const notificationLog = ref([])



const transactions = ref(

  JSON.parse(localStorage.getItem("transactions")) || []

)



function addTransaction() {

  if (!description.value || amount.value <= 0) return



  transactions.value.push({

    id: Date.now(),

    desc: description.value,

    amount: amount.value,

    type: type.value,

    date: new Date().toISOString()

  })



  description.value = ""

  amount.value = 0

}



function deleteTransaction(id) {

  transactions.value =

    transactions.value.filter(

      item => item.id !== id

    )

}



function clearAll() {

  transactions.value = []

}



const filteredTransactions = computed(() => {

  if (filterType.value === "all") {

    return transactions.value

  }



  return transactions.value.filter(

    t => t.type === filterType.value

  )

})



const totalIncome = computed(() => {

  return transactions.value

    .filter(t => t.type === "income")

    .reduce((sum, t) => sum + t.amount, 0)

})



const totalExpenses = computed(() => {

  return transactions.value

    .filter(t => t.type === "expense")

    .reduce((sum, t) => sum + t.amount, 0)

})



const balance = computed(() => {

  return totalIncome.value - totalExpenses.value

})



const isOverBudget = computed(() => {

  return totalExpenses.value > budgetLimit.value

})



const expensePercentage = computed(() => {

  if (budgetLimit.value === 0) return 0



  return Math.min(

    Math.round(

      (totalExpenses.value /

        budgetLimit.value) * 100

    ),

    100

  )

})



const categorySummary = computed(() => ({

  income: totalIncome.value,

  expense: totalExpenses.value

}))



const budgetStatus = computed(() => {

  return isOverBudget.value

    ? "⚠️ Over Budget"

    : "✅ Within Budget"

})



watch(

  transactions,

  value => {

    localStorage.setItem(

      "transactions",

      JSON.stringify(value)

    )

  },

  { deep: true }

)



watch(balance, value => {

  if (value < 0) {

    alert("Balance is negative!")

  }

})



watch(isOverBudget, value => {

  if (value) {

    notificationLog.value.push(

      `Budget exceeded at ${new Date().toLocaleTimeString()}`

    )

  }

})

</script>



<style>

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Segoe UI", sans-serif;
  background: #f3f4f6;
  padding: 30px;
}

.container {
  max-width: 950px;
  margin: auto;
  background: white;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
}

h1 {
  text-align: center;
  margin-bottom: 25px;
  color: #1f2937;
}

.form {
  display: flex;
  gap: 12px;
  margin-bottom: 25px;
}

.form input,
.form select {
  flex: 1;
}

input,
select {
  padding: 12px;
  border: 1px solid #d1d5db;
  border-radius: 10px;
  outline: none;
  font-size: 14px;
}

input:focus,
select:focus {
  border-color: #3b82f6;
}

button {
  padding: 12px 18px;
  border: none;
  border-radius: 10px;
  background: #2563eb;
  color: white;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}

button:hover {
  background: #1d4ed8;
}

.budget-section {
  background: #f9fafb;
  padding: 15px;
  border-radius: 12px;
  margin-bottom: 20px;
}

.budget-section label {
  display: block;
  margin-bottom: 8px;
  font-weight: bold;
}

.summary {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 15px;
  margin-bottom: 25px;
}

.summary h2,
.summary h3 {
  background: #f9fafb;
  padding: 15px;
  border-radius: 12px;
  text-align: center;
}

.progress-container {
  height: 35px;
  background: #e5e7eb;
  border-radius: 30px;
  overflow: hidden;
  margin-bottom: 20px;
}

.progress-bar {
  height: 100%;
  background: linear-gradient(
    90deg,
    #ef4444,
    #f97316
  );
  color: white;
  font-weight: bold;
  text-align: center;
  line-height: 35px;
}

.filter {
  margin-bottom: 20px;
}

.filter select {
  width: 200px;
}

ul {
  list-style: none;
}

li {
  background: #f9fafb;
  margin-bottom: 10px;
  padding: 15px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border: 1px solid #e5e7eb;
  transition: 0.3s;
}

li:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.income {
  background: #dcfce7;
  color: #15803d;
  padding: 5px 10px;
  border-radius: 20px;
  font-weight: bold;
}

.expense {
  background: #fee2e2;
  color: #dc2626;
  padding: 5px 10px;
  border-radius: 20px;
  font-weight: bold;
}

.clear {
  width: 100%;
  margin-top: 15px;
  background: #dc2626;
}

.clear:hover {
  background: #b91c1c;
}

.summary-box,
.log {
  margin-top: 25px;
  background: #f9fafb;
  padding: 20px;
  border-radius: 12px;
}

.summary-box h3,
.log h3 {
  margin-bottom: 15px;
  color: #1f2937;
}

.summary-box p {
  margin-bottom: 10px;
}

.log ul li {
  background: white;
}

@media (max-width: 768px) {
  .form {
    flex-direction: column;
  }

  .summary {
    grid-template-columns: 1fr;
  }

  li {
    flex-direction: column;
    gap: 10px;
    text-align: center;
  }
}
</style>


