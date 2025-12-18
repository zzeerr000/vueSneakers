<template>
  <div
    class="border border-slate-200 flex justify-between p-4 rounded-xl hover:shadow-xl hover:-translate-y-0.5 cursor-pointer"
  >
    <img class="w-16 h-16" :src="imageUrl" alt="sneaker" />
    <div class="flex-1 px-3">
      <p>{{ sneakerName }}</p>
      <div class="text-sm text-slate-500">Количество: {{ quantity }}</div>
      <b>{{ price * quantity }}</b>
    </div>
    <div class="flex items-center gap-2">
      <button
        class="h-9 w-9 rounded-xl border border-slate-200 bg-white text-lg font-semibold shadow-sm hover:border-slate-300 hover:shadow transition cursor-pointer"
        @click="handleDecrement"
      >
        −
      </button>
      <span class="min-w-[32px] text-center text-base font-semibold">
        {{ quantity }}
      </span>
      <button
        class="h-9 w-9 rounded-xl border border-lime-400 bg-lime-100 text-lg font-semibold text-lime-700 shadow-sm hover:bg-lime-200 hover:border-lime-500 transition cursor-pointer"
        @click="handleIncrement"
      >
        +
      </button>
      <img
        class="cursor-pointer opacity-70 hover:opacity-100"
        src="/close.svg"
        @click="handleRemove"
        alt=""
      />
    </div>
  </div>
</template>

<script setup>
defineProps({
  imageUrl: String,
  sneakerName: String,
  price: Number,
  quantity: Number,
  handleRemove: Function,
  handleIncrement: Function,
  handleDecrement: Function,
});
</script>
