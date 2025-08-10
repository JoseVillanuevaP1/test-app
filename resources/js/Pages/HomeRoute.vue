<script setup>
import axios from "axios";
import { ref } from "vue";

const tests = ref([]);
const loading = ref(false);

const getValue = async () => {
    loading.value = true;
    try {
        const { data } = await axios.get("/api/test"); // ← endpoint correcto
        tests.value = data.data || data;
    } catch (error) {
        console.error(error);
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div>
        <h2>HOME</h2>
        <router-link to="/test">Take me to Test page</router-link>
        <br>
        <button @click.prevent="getValue">Trigger Endpoint</button>

        <div v-if="loading">Cargando...</div>

        <ul v-else>
            <li v-for="item in tests" :key="item.id">
                {{ item.nombre }} - {{ item.status ? 'Activo' : 'Inactivo' }}
            </li>
        </ul>
    </div>
</template>