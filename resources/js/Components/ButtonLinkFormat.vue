<template>
    <div class="form-group mb-4 mr-2">
        <Link class="inline-flex items-center px-4 py-4 border border-transparent font-semibold text-xs text-white uppercase hover:bg-yellow-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150" :href="href">{{ text }}</Link>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";
export default {
    name: "ButtonLinkFormat",
    props: ['text', 'href'],
    components: {
        Link,
    },
}
</script>

<style scoped>

</style>
