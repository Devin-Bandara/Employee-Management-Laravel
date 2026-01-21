<script setup>
import { useForm } from "@inertiajs/vue3";
import { onMounted, ref, defineProps, watch } from "vue";
import axios from "axios";
import jsPDF from "jspdf";
import autoTable from "jspdf-autotable";
import { showSuccess, showError, confirmDelete } from "@/utils/alerts";
import SearchableDropdown from "@/Components/SearchableDropdown.vue";
import { confirmUpdate } from "../../Utils/alerts";

const props = defineProps({
    employee: {
        type: Object,
        default: null,
    },
});

// Setup Form Data
const form = useForm({
    EMPSNO: props.employee ? props.employee.EMPSNO : null,
    EMPEMP: props.employee ? props.employee.EMPEMP : "",
    EMPNAM: props.employee ? props.employee.EMPNAM : "",
    EMPBAL: props.employee ? props.employee.EMPBAL : 0,
    EMPDEPSNO: props.employee ? props.employee.EMPDEPSNO : "",
    EMPDOB: props.employee ? props.employee.EMPDOB : "",
    EMPMOF: props.employee ? props.employee.EMPMOF : "M",
    EMPACTYN: props.employee ? props.employee.EMPACTYN === "Y" : true,
});

// Fetch Departments
const departments = ref([]);
const selectedDept = ref(null);
const maxDate = new Date().toISOString().split("T")[0];
watch(selectedDept, (newVal) => {
    form.EMPDEPSNO = newVal ? newVal.SYSSNO : "";
});
onMounted(async () => {
    try {
        const response = await axios.get("/api/departments");
        departments.value = response.data;
        if (props.employee && props.employee.EMPDEPSNO) {
            const foundDept = departments.value.find(
                (d) => d.SYSSNO == props.employee.EMPDEPSNO,
            );
            selectedDept.value = foundDept || null;
        }
    } catch (e) {
        console.error("Failed to load departments");
    }
});

// Submit Function
const submit = async() => {
    const transformedForm = form.transform((data) => ({
        ...data,
        EMPACTYN: data.EMPACTYN ? "Y" : "N",
    }));

    if (props.employee) {
        const isConfirmed = await confirmUpdate();
        if(!isConfirmed){
            return
        }
        transformedForm.put(`/api/employees/edit/${props.employee.EMPSNO}`, {
            onSuccess: () => {
                showSuccess("Employee updated successfully");
            },
            onError: () => alert("Error updating employee."),
        });
    } else {
        transformedForm.post("/employees", {
            onSuccess: () => {
                form.reset();
                showSuccess("Employee created successfully");
            },
            onError: () => alert("Error creating employee."),
        });
    }
};

const generateSinglePDF = () => {
    const doc = new jsPDF();
    doc.text("Employee Profile", 14, 20);

    const empData = [
        ["Employee ID", form.EMPEMP],
        ["Name", form.EMPNAM],
        ["Salary", form.EMPBAL],
        [
            "Department",
            departments.value.find((d) => d.SYSSNO == form.EMPDEPSNO)?.SYSDES ||
                form.EMPDEPSNO,
        ],
        ["Date of Birth", form.EMPDOB],
        ["Gender", form.EMPMOF === "M" ? "Male" : "Female"],
        ["Status", form.EMPACTYN ? "Active" : "Inactive"],
    ];

    autoTable(doc, {
        startY: 30,
        head: [["Field", "Value"]],
        body: empData,
        theme: "grid",
        headStyles: { fillColor: [79, 70, 229] }, // Indigo-600 to match theme
        columnStyles: { 0: { fontStyle: "bold", width: 50 } },
    });

    doc.save(`Employee_${form.EMPEMP || "New"}.pdf`);
};
</script>

<template>
    <div
        class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8"
    >
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                {{
                    props.employee
                        ? "Edit Employee Profile"
                        : "Create New Employee"
                }}
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                {{
                    props.employee
                        ? "Update existing records below"
                        : "Fill in the details to onboard a new staff member"
                }}
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-xl">
            <div
                class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-gray-100 relative overflow-hidden"
            >
                <!-- Decorative top border -->
                <div
                    class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"
                ></div>

                <!-- Print Button (Only for Edit) -->
                <div v-if="props.employee" class="absolute top-4 right-4">
                    <button
                        @click="generateSinglePDF"
                        type="button"
                        class="text-gray-400 hover:text-indigo-600 transition-colors p-1"
                        title="Print PDF"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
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
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Employee ID & Name Row -->
                    <div
                        class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6"
                    >
                        <!-- Employee ID (Floating Label) -->
                        <div class="sm:col-span-2 relative">
                            <input
                                type="number"
                                id="emp_id"
                                v-model="form.EMPEMP"
                                required
                                :readonly="!!props.employee"
                                class="peer block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 text-gray-900 placeholder-transparent focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm h-10"
                                placeholder="ID"
                            />
                            <label
                                for="emp_id"
                                class="absolute left-3 -top-2.5 bg-white px-1 text-xs text-gray-500 transition-all peer-placeholder-shown:top-2 peer-placeholder-shown:text-sm peer-placeholder-shown:text-gray-400 peer-focus:-top-2.5 peer-focus:text-xs peer-focus:text-indigo-600"
                            >
                                Employee ID
                            </label>
                            <p
                                v-if="form.errors.EMPEMP"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.EMPEMP }}
                            </p>
                        </div>

                        <!-- Name (Floating Label) -->
                        <div class="sm:col-span-4 relative">
                            <input
                                type="text"
                                id="name"
                                v-model="form.EMPNAM"
                                required
                                class="peer block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 text-gray-900 placeholder-transparent focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm h-10"
                                placeholder="Name"
                            />
                            <label
                                for="name"
                                class="absolute left-3 -top-2.5 bg-white px-1 text-xs text-gray-500 transition-all peer-placeholder-shown:top-2 peer-placeholder-shown:text-sm peer-placeholder-shown:text-gray-400 peer-focus:-top-2.5 peer-focus:text-xs peer-focus:text-indigo-600"
                            >
                                Full Name
                            </label>
                        </div>
                    </div>

                    <!-- Department & Salary Row -->
                    <div
                        class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2"
                    >
                    <!-- Department Select -->
                        <div>
                            <label
                                class="block text-xs font-medium text-gray-700 mb-1"
                                >Department</label
                            >

                            <!-- Use your custom component -->
                            <SearchableDropdown
                                v-model="selectedDept"
                                :options="departments"
                                label="SYSDES"
                                track-by="SYSSNO"
                                placeholder="Select Department"
                            />

                            <!-- Validation Error Message -->
                            <div
                                v-if="form.errors.EMPDEPSNO"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.EMPDEPSNO }}
                            </div>
                        </div>

                        <!-- Salary Input -->
                        <div class="relative mt-auto">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                            >
                                <!-- CHANGED HERE: $ -> LKR -->
                                <span
                                    class="text-gray-500 sm:text-sm font-medium"
                                    >LKR</span
                                >
                            </div>
                            <input
                                type="text"
                                id="salary"
                                v-model="form.EMPBAL"
                                required
                                class="peer block w-full rounded-md border border-gray-300 pl-12 py-2 text-gray-900 placeholder-transparent focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm h-10"
                                placeholder="0.00"
                            />
                            <!-- Adjusted left padding (pl-12) to make room for wider LKR text -->
                            <label
                                for="salary"
                                class="absolute left-12 -top-2.5 bg-white px-1 text-xs text-gray-500 transition-all peer-placeholder-shown:top-2 peer-placeholder-shown:text-sm peer-placeholder-shown:text-gray-400 peer-focus:-top-2.5 peer-focus:text-xs peer-focus:text-indigo-600"
                            >
                                Salary
                            </label>
                        </div>
                    </div>

                    <!-- DOB -->
                    <div class="relative">
                        <input
                            type="date"
                            id="dob"
                            v-model="form.EMPDOB"
                            required
                            :max="maxDate"
                            class="peer block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm h-10"
                        />
                        <label
                            for="dob"
                            class="absolute left-3 -top-2.5 bg-white px-1 text-xs text-gray-500"
                        >
                            Date of Birth
                        </label>
                    </div>

                    <!-- Gender Radio Cards -->
                    <div>
                        <label
                            class="text-xs font-medium text-gray-700 block mb-2"
                            >Gender</label
                        >
                        <div class="grid grid-cols-2 gap-3">
                            <!-- Male Option -->
                            <label class="cursor-pointer relative">
                                <input
                                    type="radio"
                                    v-model="form.EMPMOF"
                                    value="M"
                                    class="peer sr-only"
                                />
                                <div
                                    class="rounded-md border border-gray-300 bg-white p-3 hover:bg-gray-50 peer-checked:border-indigo-500 peer-checked:ring-2 peer-checked:ring-indigo-500 peer-checked:bg-indigo-50 transition-all text-center"
                                >
                                    <span
                                        class="block text-sm font-medium text-gray-900 peer-checked:text-indigo-700"
                                        >Male</span
                                    >
                                </div>
                            </label>
                            <!-- Female Option -->
                            <label class="cursor-pointer relative">
                                <input
                                    type="radio"
                                    v-model="form.EMPMOF"
                                    value="F"
                                    class="peer sr-only"
                                />
                                <div
                                    class="rounded-md border border-gray-300 bg-white p-3 hover:bg-gray-50 peer-checked:border-pink-500 peer-checked:ring-2 peer-checked:ring-pink-500 peer-checked:bg-pink-50 transition-all text-center"
                                >
                                    <span
                                        class="block text-sm font-medium text-gray-900 peer-checked:text-pink-700"
                                        >Female</span
                                    >
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Active Toggle Switch -->
                    <div
                        class="flex items-center justify-between border-t border-gray-100 pt-4"
                    >
                        <span class="flex-grow flex flex-col">
                            <span class="text-sm font-medium text-gray-900"
                                >Employee Status</span
                            >
                            <span class="text-xs text-gray-500"
                                >Toggle to activate or deactivate account</span
                            >
                        </span>

                        <label
                            class="relative inline-flex items-center cursor-pointer"
                        >
                            <input
                                type="checkbox"
                                v-model="form.EMPACTYN"
                                class="sr-only peer"
                            />
                            <div
                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"
                            ></div>
                            <span
                                class="ml-3 text-sm font-medium text-gray-900"
                                >{{
                                    form.EMPACTYN ? "Active" : "Inactive"
                                }}</span
                            >
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 flex gap-3">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition-all hover:shadow-md"
                        >
                            {{
                                props.employee
                                    ? "Update Profile"
                                    : "Create Account"
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
