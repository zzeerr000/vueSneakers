<script setup>
import SneakerCard from "./SneakerCard.vue";
defineProps({
  sneakersArray: Array,
  handleLike: Function,
  handleAddOne: Function,
  handleDecrementOne: Function,
});
</script>

<template>
  <div class="grid grid-cols-4 gap-5">
    <SneakerCard
      v-for="item in sneakersArray"
      :key="item.id"
      :sneaker-name="item.title"
      :image-url="item.imageUrl"
      :price="item.price"
      :cart-quantity="item.cartQuantity || 0"
      :parent-id="item.id"
      :isLiked="item.isLiked"
      :is-added="item.isAdded"
      :handle-like-func="() => handleLike(item)"
      :handle-add-func="() => handleAddOne(item)"
      :handle-decrement-func="() => handleDecrementOne(item)"
    />
  </div>
</template>
