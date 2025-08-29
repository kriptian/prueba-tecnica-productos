<template>
  <div class="container">
    <h1>Gestión de Productos 🛍️</h1>
    <p>Hecho con Laravel, Vue.js y Docker (Sail)</p>

    <form @submit.prevent="guardarProducto()" class="form-container">
      <div class="form-group">
        <label for="name">Nombre del Producto:</label>
        <input type="text" id="name" v-model="form.name" placeholder="Ej: Teclado Mecánico" required>
      </div>
      <div class="form-group">
        <label for="price">Precio:</label>
        <input type="number" step="0.01" id="price" v-model="form.price" placeholder="Ej: 50.99" required>
      </div>
      <button type="submit" class="btn btn-success">{{ editando ? 'Actualizar' : 'Guardar' }}</button>
      <button type="button" @click="limpiarFormulario()" class="btn btn-secondary" v-if="editando">Cancelar</button>
    </form>

    <hr>

    <h2>Lista de Productos</h2>
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Precio</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="products.length === 0">
          <td colspan="4">Aún no hay productos. ¡Agregá uno!</td>
        </tr>
        <tr v-for="product in products" :key="product.id">
          <td>{{ product.id }}</td>
          <td>{{ product.name }}</td>
          <td>$ {{ product.price }}</td>
          <td>
            <button @click="editarProducto(product)" class="btn btn-primary">Editar</button>
            <button @click="borrarProducto(product.id)" class="btn btn-danger">Borrar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      products: [],
      form: {
        id: null,
        name: '',
        price: ''
      },
      editando: false,
      apiKey: 'Bhv9Afy3uf1KZ5GBO9FHiyxERyfowJsG8dNggjlu9e2b467e' 
    };
  },
  mounted() {
    this.cargarProductos();
  },
  methods: {
    // Creamos una configuración de headers para no repetirla
    getApiHeaders() {
      return {
        'Accept': 'application/json',
        'Authorization': `Bearer ${this.apiKey}`
      };
    },
    async cargarProductos() {
      if (!this.apiKey || this.apiKey === 'AQUÍ_VA_LA_API_KEY_QUE_GENERASTE_ANTES') {
        alert('¡Ojo, parce! No has configurado tu API Key en el componente de Vue.');
        return;
      }
      try {
        const response = await axios.get('/api/products', { headers: this.getApiHeaders() });
        this.products = response.data;
      } catch (error) {
        console.error("Error cargando los productos:", error);
        alert("Error al cargar los productos. Revisa la consola y tu API Key.");
      }
    },
    async guardarProducto() {
      try {
        if (this.editando) {
          await axios.put(`/api/products/${this.form.id}`, this.form, { headers: this.getApiHeaders() });
        } else {
          await axios.post('/api/products', this.form, { headers: this.getApiHeaders() });
        }
        this.limpiarFormulario();
        this.cargarProductos();
      } catch (error) {
        console.error("Error guardando el producto:", error);
      }
    },
    editarProducto(product) {
      this.editando = true;
      this.form = { ...product };
    },
    async borrarProducto(id) {
      if (confirm('¿Parce, seguro que lo querés borrar?')) {
        try {
          await axios.delete(`/api/products/${id}`, { headers: this.getApiHeaders() });
          this.cargarProductos();
        } catch (error) {
          console.error("Error borrando el producto:", error);
        }
      }
    },
    limpiarFormulario() {
      this.form = { id: null, name: '', price: '' };
      this.editando = false;
    }
  }
};
</script>

<style scoped>
.container { max-width: 800px; margin: 2rem auto; font-family: sans-serif; padding: 1rem; }
.form-container { background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #eee;}
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
.form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
.btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-right: 5px; color: white; font-weight: bold; }
.btn-success { background-color: #28a745; }
.btn-secondary { background-color: #6c757d; }
.btn-primary { background-color: #007bff; }
.btn-danger { background-color: #dc3545; }
.table { width: 100%; border-collapse: collapse; }
.table th, .table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
.table th { background-color: #f2f2f2; }
.table td[colspan] { text-align: center; color: #777; padding: 20px; }
hr { margin: 2rem 0; }
</style>