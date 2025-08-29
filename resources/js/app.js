import './bootstrap';

import { createApp } from 'vue';

import ProductCrud from './components/ProductCrud.vue';

const app = createApp({});

app.component('product-crud', ProductCrud);

app.mount('#app');