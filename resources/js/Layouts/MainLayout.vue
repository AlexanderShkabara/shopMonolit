<template>
  <nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
      <div class="relative flex h-16 items-center justify-between">
        <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
          <!-- Mobile menu button-->\

          <button type="button" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" aria-controls="mobile-menu" aria-expanded="false">
            <span class="absolute -inset-0.5"></span>
            <span class="sr-only">Open main menu</span>
            <!--
              Icon when menu is closed.

              Menu open: "hidden", Menu closed: "block"
            -->
            <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <!--
              Icon when menu is open.

              Menu open: "block", Menu closed: "hidden"
            -->
            <svg class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
          <div class="hidden sm:ml-6 sm:block">
            <div class="flex space-x-4">
              <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white" -->
<!--              <Link :href="route('players.index')" class="inline-block px-3 py-2 text-white ">Игроки</Link>-->
<!--              <Link :href="route('tournament.index')" class="inline-block  px-3 py-2 text-white">Турнир</Link>-->
<!--              <Link :href="route('team.index')" class="inline-block  px-3 py-2 text-white">Команды</Link>-->
<!--              <Link :href="route('game.index')" class="inline-block  px-3 py-2 text-white">Игры</Link>-->
                    <Link :href="route('user.show')" class="inline-block  px-3 py-2 text-white">Личный кабинет</Link>
                    <Link :href="route('user.products.index')" class="inline-block  px-3 py-2 text-white">Ассортимент</Link>
                    <Link :href="route('user.cart.index')" class="inline-block  px-3 py-2 text-white">Корзина</Link>
<!--                    <Link :href="route('products.index')" class="inline-block  px-3 py-2 text-white">Продукты</Link>-->
<!--                    <Link :href="route('categories.index')" class="inline-block  px-3 py-2 text-white">Категории</Link>-->
<!--                    <Link :href="route('roles.index')" class="inline-block  px-3 py-2 text-white">Роли</Link>-->
<!--                    <Link :href="route('doctors.index')" class="inline-block  px-3 py-2 text-white">Доктора</Link>-->
<!--                    <Link :href="route('promocodes.index')" class="inline-block  px-3 py-2 text-white">Промокоды</Link>-->
<!--                    <Link :href="route('users.index')" class="inline-block  px-3 py-2 text-white">Пользователи</Link>-->

<!--              <a :href="route('admin.main.index')" class="inline-block  px-3 py-2 text-white" v-if="isAdminData">Админ</a>-->

            </div>
          </div>
            <div class="inline-block  px-3 py-2 text-white">
                В корзине {{ layoutAmountData }} товаров
                На сумму: {{ layoutTotalData }} рублей
                Баланс: {{ layoutBalanceData }}
            </div>

        </div>
        <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0">
          <button type="button" class="relative rounded-full bg-gray-800 p-1 text-gray-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800">
            <Link as="button" method="post" :href="route('logout')" class="inline-block  px-3 py-2 text-white">Выйти</Link>
          </button>
        </div>
      </div>
    </div>
  </nav>

    <div class="flex">
        <aside v-if="layoutIsAdmin" class="w-1/6 min-h-screen bg-gray-800 text-white px-2 sm:px-6">
            <Link :href="route('products.index')" class="inline-block  px-3 py-2 text-white">Продукты</Link>
            <Link :href="route('categories.index')" class="inline-block  px-3 py-2 text-white">Категории</Link>
            <Link :href="route('doctors.index')" class="inline-block  px-3 py-2 text-white">Доктора</Link>
            <Link :href="route('promocodes.index')" class="inline-block  px-3 py-2 text-white">Промокоды</Link>
            <Link :href="route('users.index')" class="inline-block  px-3 py-2 text-white">Пользователи</Link>
        </aside>
        <article class="w-3/4">
            <slot/>
        </article>
    </div>

</template>

<script>
import { Link } from "@inertiajs/vue3";

export default {
    name: "MainLayout",

    data() {
        return {
            layoutTotalData: 0,
            layoutAmountData: 0,
            layoutBalanceData: 0,
            layoutIsAdmin: this.$page.props.auth.user.is_admin,
        }
    },


    mounted() {
        window.addEventListener('changeTotal', (event) => {
        this.layoutTotalData = event.detail.total
        this.layoutAmountData = event.detail.amount
        this.layoutBalanceData = event.detail.balance
        });
        this.getTotal()
        window.addEventListener('changeBalance', (event) => {
            this.layoutBalanceData = event.detail.balance
        });
    },

    methods: {
        getTotal() {
            axios.get('/products/reference')
                .then(res => {
                    this.layoutTotalData = res.data.total
                    this.layoutAmountData = res.data.amount
                    this.layoutBalanceData = res.data.balance
                    // this.layoutIsAdmin = res.data.is_admin
                })
        }
    },


    components: { Link },

}
</script>
