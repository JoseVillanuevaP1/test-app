import { defineStore } from "pinia";
import axios from "axios";

// un lugar para almacenar
export const useTestStore = defineStore("test", {
    // datos
    state: () => ({
        tests: [],
        loading: false,
    }),

    // metodos
    actions: {
        async fetchTests() {
            this.loading = true;
            try {
                const { data } = await axios.get("/api/test");
                this.tests = data.data || data;
            } catch (error) {
                console.error(error);
            } finally {
                this.loading = false;
            }
        },
    },
});
