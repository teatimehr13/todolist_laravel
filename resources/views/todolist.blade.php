<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
            /* background: hsla(220, 14%, 94%, 1); */
        }

        .container {
            height: 100%;
        }

        .task-container {
            display: flex;
            flex-direction: column;
            background: hsla(220, 14%, 94%, 1);
            width: 400px;
            max-height: 100%;
            min-height: 400px;
            border-radius: .75rem;
            box-shadow: 0px 1px 1px #091e4240, 0px 0px 1px #091e424f;
        }

        .task-title {
            margin-bottom: .75rem;
        }

        .task-title>h2 {
            padding: 1rem 1rem 0;
            margin: 0;
        }

        .task-list-cards {
            list-style: none;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            padding: .5rem .5rem;
            gap: .5rem;
            max-height: 400px;
            overflow-y: auto;
        }

        .list-card {
            position: relative;
            min-height: 36px;
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0px 1px 1px #091e4240, 0px 0px 1px #091e424f;
            color: #172b4d;
            cursor: pointer;
            scroll-margin: 8px;
        }

        .card-title {
            padding: .5rem .5rem;
            display: flex;
            flex: 1 1 auto;
            gap: 10px;
        }

        .circle-pri {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 1px solid hsla(220, 14%, 94%, 1);
            /* background: red; */
            align-self: center;
            flex: 0 0 auto;
        }

        .checkbox-con {
            flex: 1 1 auto;
        }

        .task-tab {
            padding: .5rem .5rem 0;
        }

        .is_active {
            background: #85c4e5 !important;
            color: white !important;
        }

        .is_done {
            text-decoration: line-through rgba(55, 53, 47, .25);
            color: rgb(172 173 177) !important;
        }

        .del-btn {
            opacity: 0;
            transform: translateY(2px) scale(0.9);
            transition: all .2s ease;
        }

        .list-card:hover .del-btn {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .list-card:hover {
            outline: 2px solid #85c4e5;
        }

        .text-chop {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.4.1/dist/flowbite.min.css" rel="stylesheet" />

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body>
    <div id="app">
        <div class="container">
            <div class="task-container">
                <div class="task-title">
                    <h2 class="text-2xl font-bold dark:text-white">
                        待辦事項
                    </h2>
                </div>

                <div class="sm:hidden">
                    <label for="tabs" class="sr-only">Select your country</label>
                    <select id="tabs"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        <option>全部</option>
                        <option>已完成</option>
                        <option>未完成</option>
                    </select>
                </div>
                <ul
                    class="p-2 hidden text-sm font-medium text-center text-gray-500 rounded-lg sm:flex dark:divide-gray-700 dark:text-gray-400">
                    <li class="w-full focus-within:z-10" @click="filter_type = 'all'">
                        <a href="#" :class="filter_type === 'all' ? 'is_active' : ''"
                            class="inline-block w-full p-3 text-gray-900 bg-white border-r border-gray-200 dark:border-gray-700 rounded-s-lg focus:outline-none dark:bg-gray-700 dark:text-white"
                            aria-current="page">全部</a>
                    </li>
                    <li class="w-full focus-within:z-10" @click="filter_type = 'done'">
                        <a href="#" :class="filter_type === 'done' ? 'is_active' : ''"
                            class="inline-block w-full p-3 bg-white border-r border-gray-200 dark:border-gray-700 hover:text-gray-700 hover:bg-gray-50  focus:outline-none dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700">已完成</a>
                    </li>
                    <li class="w-full focus-within:z-10" @click="filter_type = 'todo'">
                        <a href="#" :class="filter_type === 'todo' ? 'is_active' : ''"
                            class="inline-block w-full p-3 bg-white border-r border-gray-200 dark:border-gray-700 hover:text-gray-700 hover:bg-gray-50  focus:outline-none dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700">未完成</a>
                    </li>
                </ul>

                <ol class="task-list-cards">
                    <li v-for="task in switch_status" :key="task.id">
                        <div class="list-card" @click="openModal(task, 'upd')">
                            <div class="card-title">
                                <div class="flex items-center me-4 checkbox-con text-chop" style="overflow:hidden">
                                    <input type="checkbox" v-model="task.is_completed" @click.stop true-value="1"
                                        false-value="0" @change="swIsCompleted(task)"
                                        class="ms-1 w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 rounded-sm">
                                    <label class="ms-2 text-sm font-medium text-gray-900 text-chop"
                                        :class="task.is_completed == 1 ? 'is_done' : ''">
                                        @{{ task.title }}
                                    </label>
                                </div>
                                <div class="del-btn-con" title="刪除">
                                    <button type="button" @click.stop="delTask(task.id)" class="del-btn"
                                        style="vertical-align: middle">
                                        <svg class="w-5 h-5 text-red-500 red:text-white " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                                d="M8 8v1h4V8m4 7H4a1 1 0 0 1-1-1V5h14v9a1 1 0 0 1-1 1ZM2 1h16a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1Z" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="circle-pri" :class="getPriorityClass(task.priority)"></div>
                            </div>
                        </div>
                    </li>
                </ol>

                <div class="p-2">
                    <button type="button" @click="openModal('','ins')"
                        class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">新增</button>
                </div>
            </div>
        </div>


        <!-- Main modal -->
        <div id="crud-modal" ref="crudModalRef" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                    <!-- Modal header -->
                    <div
                        class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            待辦事項
                        </h3>
                        <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                            data-modal-toggle="crud-modal">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">關閉</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form class="p-4 md:p-5">
                        <div class="grid gap-4 mb-4 grid-cols-2">
                            <div class="col-span-2">
                                <label for="name"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">標題</label>
                                <input type="text"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                    placeholder="Type product name" required="" v-model="modalData.title">
                            </div>
                            <div class="col-span-2">
                                <label for="category"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">優先度</label>
                                <select id="category" v-model="modalData.priority"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                    <option value="0" selected="0">無</option>
                                    <option value="1">高 🔴</option>
                                    <option value="2">中 🟡</option>
                                    <option value="3">低 🟢</option>
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label for="description"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">描述</label>
                                <textarea id="description" rows="4"
                                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Write product description here" v-model="modalData.description"></textarea>
                            </div>
                        </div>
                        <button v-if="addupd_btn == 'upd'" type="button" @click="updTask"
                            class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            儲存
                        </button>

                        <button v-if="addupd_btn == 'add'" type="button" @click="addTask"
                            class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            新增
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.4.1/dist/flowbite.min.js"></script>
    <script>
        const {
            createApp,
            ref,
            reactive,
            onMounted,
            computed
        } = Vue

        createApp({
            setup() {
                const tasks = ref([]);
                const newTesk = ref('');
                const modal = ref(null);
                const filter_type = ref('all');
                const modalData = ref({});
                const addupd_btn = ref('');

                const switch_status = computed(() => {
                    switch (filter_type.value) {
                        case 'done':
                            return tasks.value.filter(e => e.is_completed == 1)
                        case 'todo':
                            return tasks.value.filter(e => e.is_completed == 0)
                        default:
                            return tasks.value
                    };
                })


                onMounted(async () => {
                    const res = await axios.get('/api/todolist');
                    tasks.value = res.data.data;

                    const showModal = ref(false);
                    const crudModalRef = ref(null)
                    const $targetEl = document.getElementById('crud-modal');
                    modal.value = new Modal($targetEl);
                });


                const addTask = async () => {
                    const res = await axios.post(`/api/todolist`, modalData.value);
                    const resAll = await axios.get('/api/todolist');
                    tasks.value = resAll.data.data;
                    modal.value?.hide();
                }

                const delTask = async (id) => {
                    const res = await axios.delete(`/api/todolist/${id}`);
                    const resAll = await axios.get('/api/todolist');
                    tasks.value = resAll.data.data;
                }

                const updTask = async () => {
                    // console.log(modalData.value);
                    const res = await axios.put(`/api/todolist/${modalData.value.id}`,
                        modalData.value
                    );

                    const resAll = await axios.get('/api/todolist');
                    tasks.value = resAll.data.data;
                    modal.value?.hide();
                }

                const swIsCompleted = async (task) => {
                    try {
                        await axios.patch(`/api/todolist/swIsCompleted/${task.id}`, {
                            is_completed: task.is_completed
                        })
                        // console.log('更新成功')
                    } catch (err) {
                        console.error('更新失敗', err)
                    }
                }

                const openModal = (task, method) => {
                    modalData.value = {
                        ...task
                    };
                    method == 'upd' ? addupd_btn.value = 'upd' : addupd_btn.value = 'add';
                    // console.log(modalData.value);
                    modal.value?.show();
                }



                const getPriorityClass = (p) => {
                    switch (p) {
                        case 0:
                            return '';
                        case 1:
                            return 'bg-red-500';
                        case 2:
                            return 'bg-yellow-300';
                        case 3:
                            return 'bg-green-500';
                        default:
                            return '';
                    }
                }

                return {
                    tasks,
                    openModal,
                    switch_status,
                    filter_type,
                    swIsCompleted,
                    getPriorityClass,
                    modalData,
                    updTask,
                    delTask,
                    addupd_btn,
                    addTask
                }
            }
        }).mount('#app');
    </script>
</body>

</html>
