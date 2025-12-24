<template>
    <div class="form-group mb-4 mr-2">
        <a href="#" class="inline-block items-center px-4 py-4 border border-transparent font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">{{ text }}</a>
    </div>
</template>

<script>
export default {
    name: "ButtonAFormat",
    props: ['text']
}
</script>

<style scoped>

</style>
