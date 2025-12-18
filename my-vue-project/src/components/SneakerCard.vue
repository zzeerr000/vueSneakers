<script setup>
defineProps({
  imageUrl: String,
  sneakerName: String,
  sexId: String,
  price: Number,
  isAdded: Boolean,
  isLiked: Boolean,
  parentId: Number,
  handleLikeFunc: Function,
  handleAddFunc: Function,
  handleDecrementFunc: Function,
  cartQuantity: Number,
});
</script>

<template>
  <div
    class="relative border border-slate-100 rounded-4xl p-8 cursor-pointer hover:-translate-y-2 hover:shadow-xl transition"
  >
    <img
      @click="handleLikeFunc"
      :src="isLiked ? '/like-2.svg' : '/like-1.svg'"
      alt=""
      class="absolute top-8 left-8 w-1/6"
    />

    <img :src="imageUrl" alt="sneaker" />
    <p class="font-medium">{{ sexId }} Кроссовки</p>
    <p class="font-medium">{{ sneakerName }}</p>
    <div class="flex justify-between mt-5">
      <div class="flex flex-col">
        <span class="text-slate-500">ЦЕНА:</span>
        <b>{{ price }}</b>
      </div>
      <div class="flex items-center gap-2">
        <button
          class="h-9 w-9 rounded-xl border border-slate-200 bg-white text-lg font-semibold shadow-sm hover:border-slate-300 hover:shadow transition disabled:opacity-40 disabled:shadow-none cursor-pointer"
          :disabled="!cartQuantity"
          @click.stop="handleDecrementFunc"
        >
          −
        </button>
        <span class="min-w-[32px] text-center text-base font-semibold">
          {{ cartQuantity || 0 }}
        </span>
        <button
          class="h-9 w-9 rounded-xl border border-lime-400 bg-lime-100 text-lg font-semibold text-lime-700 shadow-sm hover:bg-lime-200 hover:border-lime-500 transition cursor-pointer"
          @click.stop="handleAddFunc"
        >
          +
        </button>
      </div>
    </div>
  </div>
</template>
