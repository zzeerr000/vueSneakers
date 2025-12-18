<template>
  <div class="flex justify-between mb-10">
    <h2 class="text-2xl font-bold">Корзина</h2>
    <img
      class="cursor-pointer opacity-70 hover:opacity-100"
      src="/close.svg"
      @click="handleShowDrawer"
      alt=""
    />
  </div>
</template>

<script setup>
import { inject } from "vue";

const handleShowDrawer = inject("showDrawerFunc");
</script>
