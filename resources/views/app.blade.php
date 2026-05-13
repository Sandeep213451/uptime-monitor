<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uptime Monitor</title>
    <!-- TailwindCSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Vue 3 CDN -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <div id="app" class="max-w-4xl mx-auto p-6 mt-10 bg-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-gray-900 border-b pb-2">Uptime Monitor Clients</h1>
        
        <div v-if="loading">
            <p class="text-gray-600">Loading clients...</p>
        </div>
        
        <div v-else>
            <label class="block text-sm font-medium text-gray-700 mb-2">Select a Client Email:</label>
            <select 
                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm mb-6"
                v-model="selectedClient"
            >
                <option :value="null" disabled>-- Select a Client --</option>
                <option v-for="client in clients" :key="client.id" :value="client">
                    @{{ client.email }}
                </option>
            </select>

            <div v-if="selectedClient">
                <h2 class="text-lg font-semibold mb-3">Websites for @{{ selectedClient.email }}:</h2>
                <ul v-if="selectedClient.websites && selectedClient.websites.length > 0" class="list-disc pl-5 space-y-2">
                    <li v-for="website in selectedClient.websites" :key="website.id">
                        <a 
                            href="#" 
                            @click.prevent="openDialog(website.url)"
                            class="text-indigo-600 hover:text-indigo-800 hover:underline"
                        >
                            @{{ website.url }}
                        </a>
                        <span v-if="website.last_checked_at" class="text-xs text-gray-500 ml-2">
                            (Status: @{{ website.is_up ? '🟢 Up' : '🔴 Down' }})
                        </span>
                    </li>
                </ul>
                <p v-else class="text-gray-500 italic">No websites found for this client.</p>
            </div>
        </div>

        <!-- Dialog Modal -->
        <div v-if="dialogWebsite" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-lg shadow-xl max-w-md w-full">
                <h3 class="text-lg font-bold text-gray-900 mb-4">External Link Warning</h3>
                <p class="text-gray-600 mb-6">
                    You are about to visit <span class="font-semibold">@{{ dialogWebsite }}</span>. Do you want to continue?
                </p>
                <div class="flex justify-end space-x-3">
                    <button 
                        @click="closeDialog"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 focus:outline-none"
                    >
                        Cancel
                    </button>
                    <button 
                        @click="continueToWebsite"
                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 focus:outline-none"
                    >
                        Continue
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const { createApp, ref, onMounted } = Vue;

        createApp({
            setup() {
                const clients = ref([]);
                const selectedClient = ref(null);
                const loading = ref(true);
                const dialogWebsite = ref(null);

                const fetchClients = async () => {
                    try {
                        const response = await fetch('/api/clients');
                        clients.value = await response.json();
                        loading.value = false;
                    } catch (error) {
                        console.error('Error fetching clients:', error);
                        loading.value = false;
                    }
                };

                onMounted(() => {
                    fetchClients();
                });

                const openDialog = (url) => {
                    dialogWebsite.value = url;
                };

                const closeDialog = () => {
                    dialogWebsite.value = null;
                };

                const continueToWebsite = () => {
                    if (dialogWebsite.value) {
                        window.open(dialogWebsite.value, '_blank');
                    }
                    closeDialog();
                };

                return {
                    clients,
                    selectedClient,
                    loading,
                    dialogWebsite,
                    openDialog,
                    closeDialog,
                    continueToWebsite
                };
            }
        }).mount('#app');
    </script>
</body>
</html>
