<template>
    <div>
        <label for="note" class="col-sm-2 col-form-label" >Note</label>
        <textarea name="note" v-model="note" id="note" class="form-control" rows="2" placeholder="Optional"></textarea>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { usePiniaStore } from "@/store";

const props = defineProps({

})

const store = usePiniaStore();

let note = ref(null)

defineExpose({
    note,
})

onMounted(() => {
    setTimeout(() => {
        if (store.oldPurchase) {
            note.value = store.oldPurchase?.note;
        }
    },);
})
</script>
