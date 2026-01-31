<template>
    <div class="property-search">
        <h1 class="text-2xl font-bold mb-4">Property Search</h1>
        
        <form @submit.prevent="search" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Name</label>
                <input type="text" v-model="filters.name" placeholder="Property name" class="w-full p-2 border rounded">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Bedrooms</label>
                <input type="number" v-model="filters.bedrooms" placeholder="Number of bedroom" min="1" step="1" class="w-full p-2 border rounded">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Bathrooms</label>
                <input type="number" v-model="filters.bathrooms" placeholder="Number of bathrooms" min="1" step="1" class="w-full p-2 border rounded">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Storeys</label>
                <input type="number" v-model="filters.storeys" placeholder="Number of storeys" min="1" step="1" class="w-full p-2 border rounded">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Garages</label>
                <input type="number" v-model="filters.garages" placeholder="Number of garages" min="0" step="1" class="w-full p-2 border rounded">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-sm font-medium mb-1">Min Price</label>
                    <input type="number" v-model="filters.price_min" placeholder="Min price" min="1" step="1" class="w-full p-2 border rounded">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Max Price</label>
                    <input type="number" v-model="filters.price_max" placeholder="Max price" min="1" step="1" class="w-full p-2 border rounded">
                </div>
            </div>
            <div class="md:col-span-3">
                <button type="submit" :disabled="loading" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50">
                    <span v-if="loading">Searching...</span>
                    <span v-else>Search</span>
                </button>
                <button type="button" @click="reset" class="ml-2 px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                    Reset
                </button>
            </div>
        </form>

        <div v-if="loading" class="text-center py-8">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <p class="mt-2">Loading results...</p>
        </div>

        <div v-else>
            <div v-if="properties.length === 0" class="text-center py-8 text-gray-500">
                No properties found. Try adjusting your search criteria.
            </div>
            <div v-else>
                <h2 class="text-xl font-semibold mb-2">Results ({{ properties.length }})</h2>
                <table class="min-w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 p-2 text-left">Name</th>
                            <th class="border border-gray-300 p-2 text-left">Price</th>
                            <th class="border border-gray-300 p-2 text-left">Bedrooms</th>
                            <th class="border border-gray-300 p-2 text-left">Bathrooms</th>
                            <th class="border border-gray-300 p-2 text-left">Storeys</th>
                            <th class="border border-gray-300 p-2 text-left">Garages</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="property in properties" :key="property.id" class="hover:bg-gray-50">
                            <td class="border border-gray-300 p-2">{{ property.name }}</td>
                            <td class="border border-gray-300 p-2">${{ property.price.toLocaleString() }}</td>
                            <td class="border border-gray-300 p-2">{{ property.bedrooms }}</td>
                            <td class="border border-gray-300 p-2">{{ property.bathrooms }}</td>
                            <td class="border border-gray-300 p-2">{{ property.storeys }}</td>
                            <td class="border border-gray-300 p-2">{{ property.garages }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';

const filters = reactive({
    name: '',
    bedrooms: '',
    bathrooms: '',
    storeys: '',
    garages: '',
    price_min: '',
    price_max: ''
});

const properties = ref([]);
const loading = ref(false);

const search = async () => {
    loading.value = true;
    try {
        const params = {};
        Object.keys(filters).forEach(key => {
            if (filters[key] !== '') {
                params[key] = filters[key];
            }
        });
        const response = await axios.get('/api/properties/search', { params });
        properties.value = response.data;
    } catch (error) {
        console.error('Search error:', error);
        alert('Error searching properties. Please try again.');
    } finally {
        loading.value = false;
    }
};

const reset = () => {
    Object.keys(filters).forEach(key => {
        filters[key] = '';
    });
    properties.value = [];
};
</script>

<style scoped>
.property-search {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}
</style>