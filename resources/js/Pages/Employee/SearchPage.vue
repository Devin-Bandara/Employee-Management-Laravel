<script setup>
// ... (Your existing script logic remains exactly the same) ...
import { ref, onMounted, watch} from "vue";
import axios from "axios";
import { Link } from "@inertiajs/vue3";
import jsPDF from "jspdf";
import autoTable from "jspdf-autotable";
import { showSuccess, showError, confirmDelete } from "@/utils/alerts";
import SearchableDropdown from "@/Components/SearchableDropdown.vue";

// 1. Search Criteria State
const form = ref({
    EMPEMP: "",
    EMPNAM: "",
    EMPDEPSNO: "",
    EMPACTYN: "",
    EMPDOB: "",
});

// 2. State for Departments and Results
const departments = ref([]);
const employees = ref([]);
const loading = ref(false);
const selectedDept = ref(null);
const maxDate = new Date().toISOString().split("T")[0]; 

watch(selectedDept, (newVal) => {
    form.value.EMPDEPSNO = newVal ? newVal.SYSSNO : "";
});

// 3. Fetch Departments
onMounted(async () => {
    try {
        const response = await axios.get("/api/departments");
        departments.value = response.data;
    } catch (error) {
        console.error("Failed to load departments", error);
    }
    await searchEmployees();
});

// 4. Search Function
const searchEmployees = async () => {
    loading.value = true;
    try {
        const response = await axios.get("/api/employees/search", {
            params: form.value,
        });
        employees.value = response.data.sort((a, b) => b.EMPSNO - a.EMPSNO);
    } catch (error) {
        console.error("Search failed", error);
        alert("Something went wrong while searching.");
    } finally {
        loading.value = false;
    }
};

// 5. Clear Function
const clearSearch = () => {
    form.value = {
        EMPEMP: "",
        EMPNAM: "",
        EMPDEPSNO: "",
        EMPACTYN: "",
        EMPDOB: "",
    };
    employees.value = [];
};

const deleteEmployee = async (id) => {
    const isConfirmed = await confirmDelete();
    if (!isConfirmed) return;
    try {
        await axios.delete(`/api/employees/delete/${id}`);
        employees.value = employees.value.filter((emp) => emp.EMPSNO !== id);
        showSuccess("Employee deleted successfully");
    } catch (error) {
        console.error("Delete failed", error);
        alert("Failed to delete employee.");
    }
};

const generatePDF = () => {
    const doc = new jsPDF();
    doc.text("Employee Search Results", 14, 10);
    const columns = [
        { header: "ID", dataKey: "id" },
        { header: "Name", dataKey: "name" },
        { header: "Department", dataKey: "department" },
        { header: "Status", dataKey: "status" },
        { header: "Salary", dataKey: "salary" },
        { header: "M/F", dataKey: "mof" },
        { header: "DOB", dataKey: "dob" },
    ];

    const tableData = employees.value.map((emp) => ({
        id: emp.EMPEMP,
        name: emp.EMPNAM,
        department: emp.department ? emp.department.SYSDES : emp.EMPDEPSNO,
        status: emp.EMPACTYN === "Y" ? "ACTIVE" : "INACTIVE",
        salary: emp.EMPBAL,
        mof: emp.EMPMOF,
        dob: emp.EMPDOB,
    }));

    autoTable(doc, {
        head: [columns.map((col) => col.header)],
        body: tableData.map((row) => columns.map((col) => row[col.dataKey])),
        startY: 20,
        theme: "grid",
        headStyles: { fillColor: [41, 128, 185] },
    });

    doc.save("employee_report.pdf");
};
</script>

<template>
    <div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- HEADER SECTION -->
            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4"
            >
                <div>
                    <h1
                        class="text-3xl font-extrabold text-gray-900 tracking-tight"
                    >
                        Employee Directory
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Manage and search your organization's workforce.
                    </p>
                </div>

                <a
                    href="http://127.0.0.1:8000/add-employee"
                    class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all hover:-translate-y-0.5"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5 mr-2"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 4v16m8-8H4"
                        />
                    </svg>
                    Add Employee
                </a>
            </div>

            <!-- SEARCH CARD -->
            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden"
            >
                <div
                    class="p-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100"
                >
                    <h3
                        class="text-lg font-semibold text-gray-700 flex items-center gap-2"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 text-indigo-500"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                            />
                        </svg>
                        Filter Criteria
                    </h3>
                </div>

                <div
                    class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
                >
                    <!-- ID Input -->
                    <div class="space-y-1">
                        <label
                            class="text-xs font-semibold text-gray-500 uppercase tracking-wider"
                            >Employee ID</label
                        >
                        <input
                            v-model="form.EMPEMP"
                            type="number"
                            placeholder="e.g. 7001"
                            class="block w-full rounded-lg border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors sm:text-sm p-2.5 border"
                        />
                    </div>

                    <!-- Name Input -->
                    <div class="space-y-1">
                        <label
                            class="text-xs font-semibold text-gray-500 uppercase tracking-wider"
                            >Name</label
                        >
                        <input
                            v-model="form.EMPNAM"
                            type="text"
                            placeholder="e.g. John Doe"
                            class="block w-full rounded-lg border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors sm:text-sm p-2.5 border"
                        />
                    </div>

                    <!-- Department Select -->

                    <div class="space-y-1">
                        <label
                            class="text-xs font-semibold text-gray-500 uppercase tracking-wider"
                            >Department</label
                        >

                        <!-- USE THE COMPONENT HERE -->
                        <SearchableDropdown
                            v-model="selectedDept"
                            :options="departments"
                            label="SYSDES"
                            track-by="SYSSNO"
                            placeholder="Select a Department"
                        />
                    </div>

                    <!-- Status Select -->
                    <div class="space-y-1">
                        <label
                            class="text-xs font-semibold text-gray-500 uppercase tracking-wider"
                            >Status</label
                        >
                        <select
                            v-model="form.EMPACTYN"
                            class="block w-full rounded-lg border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors sm:text-sm p-2.5 border"
                        >
                            <option value="">Any Status</option>
                            <option value="Y">Active Only</option>
                            <option value="N">Inactive Only</option>
                        </select>
                    </div>

                    <!-- DOB Input -->
                    <div class="space-y-1">
                        <label
                            class="text-xs font-semibold text-gray-500 uppercase tracking-wider"
                            >Date of Birth</label
                        >
                        <input
                            v-model="form.EMPDOB"
                            type="date"
                            :max="maxDate"
                            class="block w-full rounded-lg border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 transition-colors sm:text-sm p-2.5 border"
                        />
                    </div>
                </div>

                <div
                    class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3"
                >
                    <button
                        v-if="employees.length > 0"
                        @click="generatePDF"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 mr-2 text-gray-500"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"
                            />
                        </svg>
                        Export PDF
                    </button>

                    <button
                        @click="clearSearch"
                        class="px-4 py-2 border border-transparent text-sm font-medium rounded-md text-gray-700 hover:bg-gray-200 focus:outline-none transition-colors"
                    >
                        Reset
                    </button>

                    <button
                        @click="searchEmployees"
                        :disabled="loading"
                        class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition-all"
                    >
                        <span v-if="loading" class="flex items-center gap-2">
                            <svg
                                class="animate-spin h-4 w-4 text-white"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                ></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>
                            Processing...
                        </span>
                        <span v-else>Search Records</span>
                    </button>
                </div>
            </div>

            <!-- RESULTS SECTION -->
            <div
                v-if="employees.length > 0"
                class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden"
            >
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    ID
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Employee
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Department
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Status
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Salary
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr
                                v-for="emp in employees"
                                :key="emp.EMPEMP"
                                class="hover:bg-gray-50 transition-colors"
                            >
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono"
                                >
                                    #{{ emp.EMPEMP }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div
                                            class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xs mr-3"
                                        >
                                            {{ emp.EMPNAM.charAt(0) }}
                                        </div>
                                        <div
                                            class="text-sm font-medium text-gray-900"
                                        >
                                            {{ emp.EMPNAM }}
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"
                                >
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-800"
                                    >
                                        {{
                                            emp.department
                                                ? emp.department.SYSDES
                                                : emp.EMPDEPSNO
                                        }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex px-2 text-xs leading-5 font-semibold rounded-full"
                                        :class="
                                            emp.EMPACTYN === 'Y'
                                                ? 'bg-green-100 text-green-800'
                                                : 'bg-red-100 text-red-800'
                                        "
                                    >
                                        {{
                                            emp.EMPACTYN === "Y"
                                                ? "Active"
                                                : "Inactive"
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"
                                >
                                    {{ emp.EMPBAL }}
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
                                >
                                    <div
                                        class="flex items-center justify-end gap-2"
                                    >
                                        <Link
                                            :href="`/employees/${emp.EMPSNO}/edit`"
                                            class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-1.5 rounded-md transition-colors"
                                            title="Edit"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                                                />
                                            </svg>
                                        </Link>
                                        <button
                                            @click="deleteEmployee(emp.EMPSNO)"
                                            class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-1.5 rounded-md transition-colors"
                                            title="Delete"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                                />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- EMPTY STATE -->
            <div
                v-else-if="!loading && employees.length === 0"
                class="text-center py-12 bg-white rounded-xl shadow-sm border border-dashed border-gray-300"
            >
                <svg
                    class="mx-auto h-12 w-12 text-gray-300"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                    />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">
                    No employees found
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Adjust your search filters or add a new employee to get
                    started.
                </p>
            </div>
        </div>
    </div>
</template>
