import { createApp } from "vue/dist/vue.esm-bundler.js";
import { createPinia } from "pinia";
import Multiselect from "vue-multiselect";
import VoucherFormComponent from "./component/voucher-form/VoucherFormComponent.vue";


const vueApp = createApp({});
const pinia = createPinia();

//Vue-Multiselect
vueApp.component("Multiselect", Multiselect);

// register component
vueApp.component("VoucherFormComponent", VoucherFormComponent);





vueApp.use(pinia);
// mount if exists vueRoot id
if (document.getElementById("vueRoot")) {
    vueApp.mount("#vueRoot");
}

