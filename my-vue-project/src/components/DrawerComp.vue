<template>
  <div
    class="fixed top-0 left-0 h-full w-full bg-black z-10 opacity-70"
    @click="showDrawerFunc"
  ></div>
  <div
    class="bg-white w-96 h-full fixed right-0 top-0 z-20 p-8"
    @click.stop
  >
    <DrawerHead />
    <CartList />
    <DrawerFoot />
  </div>
</template>

<script setup>
import { inject } from "vue";
import CartList from "./CartList.vue";
import DrawerFoot from "./DrawerFoot.vue";
import DrawerHead from "./DrawerHead.vue";

const showDrawerFunc = inject("showDrawerFunc");
</script>
