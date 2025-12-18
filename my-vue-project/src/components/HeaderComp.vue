<template>
  <header class="flex justify-between border-b border-slate-300 px-10 py-8">
    <div class="flex items-center gap-4">
      <img src="/logo.png" alt="img" class="w-10" />
      <div>
        <h2 class="text-xl font-bold uppercase">Vue Sneakers</h2>
        <p class="text-slate-500">Магазин лучших кроссовок</p>
      </div>
    </div>
    <ul class="flex items-center gap-10 text-gray-500">
      <li
        class="flex gap-3 items-center hover:text-black cursor-pointer"
        @click="handleShowDrawer"
      >
        <img src="/cart.svg" alt="cart" />
        <b>{{ totalPrice }}р</b>
      </li>
      <li class="flex gap-3 items-center hover:text-black cursor-pointer">
        <img src="/heart.svg" alt="cart" />
        <span>Закладки</span>
      </li>
      <li class="flex gap-1 items-center hover:text-black cursor-pointer">
        <img src="/profile.svg" alt="cart" />
        <span>Профиль</span>
      </li>
    </ul>
  </header>
</template>
<script setup>
defineProps({
  handleShowDrawer: Function,
  totalPrice: Number,
});
</script>
