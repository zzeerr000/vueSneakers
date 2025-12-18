<template>
  <div class="flex flex-col mt-10 absolute bottom-10 w-80">
    <div class="flex mb-4 justify-between border-b border-slate-200">
      <span>Итого: </span>
      <b>{{ price }}</b>
    </div>

    <div class="flex mb-6 justify-between border-b border-slate-200">
      <span>Налог 5%: </span>
      <b>{{ (price * 0.05).toFixed(2) }}</b>
    </div>

    <button
      :disabled="true"
      class="rounded-xl disabled:bg-slate-400 flex justify-between py-3 bg-lime-500 cursor-pointer hover:bg-lime-600 active:bg-lime-700"
    >
      <div class="ml-5"></div>
      <p class="text-white">Оформить заказ</p>
      <img class="relative right-0 mr-5" src="/arrow-next.svg" alt="" />
    </button>
  </div>
</template>
<script setup>
import { inject } from "vue";

const price = inject("totalPrice");
</script>
