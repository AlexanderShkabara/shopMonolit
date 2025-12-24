<template>
Добро пожаловать!
    <SecondaryButton></SecondaryButton>

</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import SecondaryButton from "@/Components/SecondaryButton.vue";
export default {
    name: "Index",
    layout: MainLayout,

    components:
        {SecondaryButton}
}
</script>

<style scoped>

</style>
