<script setup>
import { onMounted, ref, watch, reactive, provide, computed } from "vue";
import CardList from "./components/CardsList.vue";
import DrawerComp from "./components/DrawerComp.vue";
import HeaderComp from "./components/HeaderComp.vue";
import axios from "axios";

// API базовый URL
const API_BASE_URL =
  import.meta.env.VITE_API_URL || "http://localhost:8000/api";

let sneakerArray = ref([]);
let cartItems = ref([]);
let showDrawer = ref(false);

const totalPrice = computed(() =>
  cartItems.value.reduce(
    (accumulator, item) => accumulator + item.price * (item.quantity || 1),
    0
  )
);

const filterParams = reactive({
  sortBy: "title",
  filterBy: "",
});

async function fetchData() {
  try {
    const params = {
      sortBy: filterParams.sortBy,
    };

    if (filterParams.filterBy) {
      params.title = `*${filterParams.filterBy}*`;
    }

    const { data } = await axios.get(`${API_BASE_URL}/items`, { params });

    sneakerArray.value = data.map((obj) => ({
      ...obj,
      isLiked: false,
      isAdded: false,
      cartQuantity: 0,
    }));
  } catch (err) {
    console.log(err);
  }
}

async function fetchFavorites() {
  try {
    const { data: favorites } = await axios.get(`${API_BASE_URL}/liked`);

    sneakerArray.value = sneakerArray.value.map((sneaker) => {
      const favoriteSneaker = favorites.find((favorite) => {
        return favorite.parentId === sneaker.id;
      });

      if (favoriteSneaker) {
        return { ...sneaker, isLiked: true, favoriteId: favoriteSneaker.id };
      } else {
        return sneaker;
      }
    });
  } catch (err) {
    console.log(err);
  }
}

async function fetchAdded() {
  try {
    const { data: addeds } = await axios.get(`${API_BASE_URL}/added`);
    cartItems.value = addeds;

    sneakerArray.value = sneakerArray.value.map((sneaker) => {
      const addedSneaker = addeds.find((added) => {
        return sneaker.id === added.parentId;
      });
      if (addedSneaker) {
        return {
          ...sneaker,
          isAdded: true,
          addedId: addedSneaker.id,
          cartQuantity: addedSneaker.quantity || 1,
        };
      } else {
        return { ...sneaker, isAdded: false, cartQuantity: 0, addedId: null };
      }
    });
  } catch (err) {
    console.log(err);
  }
}

async function handleLike(item) {
  item.isLiked = !item.isLiked;
  try {
    if (item.isLiked) {
      const obj = {
        parentId: item.id,
      };

      await axios.post(`${API_BASE_URL}/liked`, obj);
    } else {
      await axios.delete(`${API_BASE_URL}/liked/${item.favoriteId}`);
    }
  } catch (error) {
    console.log(error);
  }
  fetchFavorites();
}

async function handleAddOne(item) {
  try {
    const payload = {
      parentId: item.id,
      quantity: 1,
    };
    await axios.post(`${API_BASE_URL}/added`, payload);
    await fetchAdded();
  } catch (error) {
    if (error.response && error.response.status === 409) {
      alert(error.response.data.error || "Недостаточно товара на складе");
    } else {
      console.log(error);
    }
  }
}

async function handleDecrementOne(item) {
  try {
    if (!item.addedId) return;
    await axios.patch(`${API_BASE_URL}/added/${item.addedId}`, {
      quantityDelta: -1,
    });
    await fetchAdded();
  } catch (error) {
    console.log(error);
  }
}

async function handleRemove(cartItem) {
  try {
    await axios.delete(`${API_BASE_URL}/added/${cartItem.id}`);
    await fetchAdded();
  } catch (error) {
    console.log(error);
  }
}

function handleChangeSort(e) {
  filterParams.sortBy = e.target.value;
}

function handleChangeInput(e) {
  filterParams.filterBy = e.target.value;
}

function handleShowDrawer() {
  showDrawer.value = !showDrawer.value;
}

onMounted(async () => {
  await fetchData();
  await fetchFavorites();
  await fetchAdded();
});
watch(filterParams, fetchData);

provide("showDrawerFunc", handleShowDrawer);
provide("totalPrice", totalPrice);
provide("addedItems", cartItems);
provide("handleRemove", handleRemove);
provide("handleAddOne", handleAddOne);
provide("handleDecrementOne", handleDecrementOne);

provide("handleIncrement", async (cartItem) => {
  try {
    await axios.patch(`${API_BASE_URL}/added/${cartItem.id}`, {
      quantityDelta: 1,
    });
    await fetchAdded();
  } catch (error) {
    if (error.response && error.response.status === 409) {
      alert(error.response.data.error || "Недостаточно товара на складе");
    } else {
      console.log(error);
    }
  }
});
provide("handleDecrement", async (cartItem) => {
  try {
    await axios.patch(`${API_BASE_URL}/added/${cartItem.id}`, {
      quantityDelta: -1,
    });
    await fetchAdded();
  } catch (error) {
    console.log(error);
  }
});
</script>

<template>
  <div class="w-4/5 m-auto bg-white mt-14 rounded-t-xl shadow-xl">
    <HeaderComp
      :handleShowDrawer="handleShowDrawer"
      :total-price="totalPrice"
    />
    <div class="p-10">
      <div class="flex justify-between">
        <h2 class="text-3xl font-bold mb-8">Все кроссовки</h2>
        <div class="flex gap-4 items-center">
          <select
            @change="(e) => handleChangeSort(e)"
            class="py-2 px-3 border border-gray-200 rounded-md outline-none focus:border-gray-400"
          >
            <option value="title">По названию</option>
            <option value="price">По цене(дешевле)</option>
            <option value="-price">По цене(дороже)</option>
          </select>
          <div class="relative">
            <input
              @input="(e) => handleChangeInput(e)"
              class="border rounded-lg py-2 pl-10 pr-4 outline-0 focus:border-gray-400 border-gray-200"
              placeholder="Поиск..."
              type="text"
              name=""
              id=""
            />
            <img class="absolute top-3 left-3" src="/search.svg" alt="" />
          </div>
        </div>
      </div>
    </div>
    <CardList
      :sneakers-array="sneakerArray"
      :handle-like="handleLike"
      :handle-add-one="handleAddOne"
      :handle-decrement-one="handleDecrementOne"
    />
    <DrawerComp v-if="showDrawer" />
  </div>
</template>
