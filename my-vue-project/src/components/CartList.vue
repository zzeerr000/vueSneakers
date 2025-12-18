<template>
  <div class="max-h-130 overflow-auto pb-6">
    <div class="flex flex-col gap-4">
      <CartItem
        v-for="item in addedItems"
        :key="item.id"
        :image-url="item.imageUrl"
        :price="item.price"
        :quantity="item.quantity"
        :sneaker-name="item.title"
        :handle-remove="() => handleRemove(item)"
        :handle-increment="() => handleIncrement(item)"
        :handle-decrement="() => handleDecrement(item)"
      />
    </div>
  </div>
</template>

<script setup>
import { inject } from "vue";
import CartItem from "./CartItem.vue";
const addedItems = inject("addedItems");
const handleRemove = inject("handleRemove");
const handleIncrement = inject("handleIncrement");
const handleDecrement = inject("handleDecrement");
</script>
