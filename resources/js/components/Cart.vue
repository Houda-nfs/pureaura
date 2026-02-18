<template>
<div class="cart">

    <h5>Votre Panier ({{ items.length }})</h5>

    <div v-if="items.length === 0">
        <p>Votre panier est vide.</p>
    </div>

    <div v-for="item in items" :key="item.id" class="mb-2">

        <strong>{{ item.name }}</strong>
        — {{ item.price }} DH
        — Qté : {{ item.qty }}

        <button @click="remove(item.id)" class="btn btn-sm btn-danger ms-2">X</button>
    </div>

    <hr>

    <p><strong>Total : {{ total }} DH</strong></p>

</div>
</template>



<script>
export default {
    data(){
        return {
            items : []
        }
    },

    computed:{
        total(){
            return this.items.reduce((s, i) => s + (i.price * i.qty), 0)
        }
    },

    methods:{

        add(product){

            // Vérifie si déjà ajouté
            let existing = this.items.find(p => p.id === product.id)

            if(existing){
                existing.qty++
            } 
            else {
                this.items.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    qty : 1
                })
            }
        },


        remove(id){
            this.items = this.items.filter(i => i.id !== id)
        }
    }
}
</script>
