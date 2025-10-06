<template>
    <form @submit.prevent="handleSubmit">
        <div class="row g-2 mb-4">
            <label for="item-class" class="form-label fw-bold">
                Voucher Types <span class="text-danger fw-bolder">*</span>
            </label>
            <Multiselect
                v-model="selectedVoucherType"
                :options="props.voucherTypes"
                label="name"
                track-by="name"
                placeholder="-- Select a voucher type --"
                :close-on-select="true"
                :value="selectedVoucherType"
            />
            <ErrorMessage
                v-if="props.errors.voucher_id"
                :error="props.errors.voucher_id[0]"
            />
        </div>

        <div class="border p-2">
            <!-- Voucher, date, ledger select -->
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label for="voucher-no" class="form-label required"
                        >Voucher no</label
                    >
                    <input
                        type="text"
                        class="form-control"
                        v-model="voucherNo"
                        id="voucher-no"
                        placeholder="Enter voucher no"
                    />
                    <ErrorMessage
                        v-if="props.errors.voucher_no"
                        :error="props.errors.voucher_no[0]"
                    />
                </div>
                <div class="col-md-3">
                    <label for="date" class="form-label required">Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        v-model="date"
                        id="date"
                        required
                    />
                    <ErrorMessage
                        v-if="props.errors.date"
                        :error="props.errors.date[0]"
                    />
                </div>
                <div class="col-md-6">
                    <label for="ledger" class="form-label">Ledgers <span class="text-danger fw-bolder">*</span></label>
                    <Multiselect
                        v-model="selectedLedger"
                        :options="props.ledgers"
                        label="name"
                        track-by="name"
                        placeholder="-- Select a ledger --"
                        :close-on-select="true"
                        @update:modelValue="addToCart"
                        :disabled="!selectedVoucherType"
                    />
                    <ErrorMessage
                        v-if="props.errors.ledger_id"
                        :error="props.errors.ledger_id[0]"
                    />
                </div>
            </div>

            <!-- Table -->
            <div class="row g-3 mb-2">
                <div class="table-responsive mb-3">
                    <table class="table table-striped table-bordered table-sm">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Ledgers</th>
                                <th
                                    v-if="
                                        selectedVoucherType?.slug ===
                                        'journal-voucher'
                                    "
                                >
                                    Debit
                                </th>
                                <th
                                    v-if="
                                        selectedVoucherType?.slug ===
                                        'journal-voucher'
                                    "
                                >
                                    Credit
                                </th>
                                <th
                                    v-if="
                                        selectedVoucherType?.slug !==
                                        'journal-voucher'
                                    "
                                    class="text-end"
                                >
                                    Amount
                                </th>
                                <th class="text-end">&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody style="vertical-align: middle !important">
                            <template v-if="cartItems.length">
                                <tr
                                    v-for="(item, index) in cartItems"
                                    :key="item.id"
                                >
                                    <td class="text-center">{{ index + 1 }}</td>
                                    <td>{{ item.name }}</td>
                                    <td
                                        v-if="
                                            selectedVoucherType?.slug ===
                                            'journal-voucher'
                                        "
                                    >
                                        <input
                                            type="number"
                                            step="any"
                                            class="form-control form-control-sm"
                                            v-model="item.debit"
                                            placeholder="0"
                                        />
                                    </td>
                                    <td
                                        v-if="
                                            selectedVoucherType?.slug ===
                                            'journal-voucher'
                                        "
                                    >
                                        <input
                                            type="number"
                                            step="any"
                                            class="form-control form-control-sm"
                                            v-model="item.credit"
                                            placeholder="0"
                                        />
                                    </td>
                                    <td
                                        v-if="
                                            selectedVoucherType?.slug !==
                                            'journal-voucher'
                                        "
                                    >
                                        <input
                                            type="number"
                                            step="any"
                                            class="form-control form-control-sm text-end"
                                            v-model="item.amount"
                                            placeholder="0"
                                        />
                                    </td>
                                    <td class="text-end print-none">
                                        <a
                                            class="btn btn-danger sm"
                                            @click="removeItem(index)"
                                        >
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="fw-bold text-end">
                                        Total
                                    </td>
                                    <td
                                        v-if="
                                            selectedVoucherType?.slug ===
                                            'journal-voucher'
                                        "
                                        class="fw-bold"
                                    >
                                        {{ totalDebit }}
                                    </td>
                                    <td
                                        v-if="
                                            selectedVoucherType?.slug ===
                                            'journal-voucher'
                                        "
                                        class="fw-bold"
                                    >
                                        {{ totalCredit }}
                                    </td>
                                    <td
                                        v-if="
                                            selectedVoucherType?.slug !==
                                            'journal-voucher'
                                        "
                                        class="fw-bold text-end"
                                    >
                                        {{ totalAmount.toFixed(2) }} BDT
                                    </td>
                                    <td></td>
                                </tr>
                            </template>

                            <template v-else>
                                <tr>
                                    <td
                                        class="text-center text-muted"
                                        colspan="10"
                                    >
                                        No ledgers in cart
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bank details (Conditionally rendered) -->
            <div v-if="shouldShowBankDetails">
                <div class="row g-3 mb-2">
                    <div class="col-md-3">
                        <label for="bank-id" class="form-label required"
                            >Bank</label
                        >
                        <Multiselect
                            v-model="selectedBank"
                            :options="props.banks"
                            label="name"
                            track-by="name"
                            placeholder="-- Select a bank --"
                            :close-on-select="true"
                        />
                        <ErrorMessage
                            v-if="props.errors.bank_id"
                            :error="props.errors.bank_id[0]"
                        />
                    </div>
                    <div class="col-md-4">
                        <label for="bank-account-id" class="form-label required"
                            >Bank A/C no</label
                        >
                        <Multiselect
                            v-model="selectedBankAccount"
                            :options="props.accounts"
                            label="custom_name"
                            track-by="name"
                            placeholder="-- Select a bank account --"
                            :close-on-select="true"
                        />
                        <ErrorMessage
                            v-if="props.errors.bank_account_id"
                            :error="props.errors.bank_account_id[0]"
                        />
                    </div>
                    <div class="col-md-3">
                        <label for="cheque-no" class="form-label"
                            >Cheque no</label
                        >
                        <input
                            type="text"
                            class="form-control"
                            v-model="chequeNo"
                            id="cheque-no"
                            placeholder="Enter cheque no"
                        />
                        <ErrorMessage
                            v-if="props.errors.cheque_no"
                            :error="props.errors.cheque_no[0]"
                        />
                    </div>
                    <div class="col-md-2">
                        <label for="cheque-date" class="form-label">Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="date"
                            v-model="chequeDate"
                            id="cheque-date"
                        />
                        <ErrorMessage
                            v-if="props.errors.cheque_date"
                            :error="props.errors.cheque_date[0]"
                        />
                    </div>
                </div>

                <div class="row g-1 mb-2">
                    <label for="pay-to" class="col-sm-2 col-form-label"
                        >Pay To</label
                    >
                    <textarea
                        name="note"
                        v-model="payTo"
                        id="pay-to"
                        class="form-control"
                        rows="2"
                        placeholder="Optional"
                    ></textarea>
                </div>
            </div>

            <!-- Note -->
            <div class="row g-1 mb-2">
                <label for="note" class="col-sm-2 col-form-label">Note</label>
                <textarea
                    name="note"
                    v-model="note"
                    id="note"
                    class="form-control"
                    rows="4"
                    placeholder="Narration(Optional)"
                ></textarea>
            </div>

            <!-- Form Actions -->
            <div class="row my-3">
                <div class="col-12 text-end">
                    <button class="btn btn-danger me-2" type="reset">
                        <i class="bi bi-archive me-1"></i> Reset
                    </button>
                    <button
                        class="btn btn-primary"
                        type="submit"
                        :disabled="disabledVoucherButton"
                    >
                        <i class="bi bi-floppy me-1"></i>
                        {{ isEditMode ? " Update Voucher" : " Save Voucher" }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import ErrorMessage from "../ErrorMessage.vue";
import {
    showConfirmationAlert,
    showValidationAlert,
    showSuccessAlert,
    showErrorAlert,
} from "@/utils/alert";

const props = defineProps({
    ledgers: {
        type: [Array, Object, null],
    },
    banks: {
        type: [Array, Object, null],
    },
    accounts: {
        type: [Array, Object, null],
    },
    voucherTypes: {
        type: [Array, Object, null],
    },
    oldVoucher: {
        type: [Array, Object, null],
    },
    generateVoucher: {
        type: [String, Number, null],
    },
    errors: {
        type: Object,
        default: () => ({}),
    },
});

const selectedVoucherType = ref(null);
const selectedLedger = ref(null);
const selectedBank = ref(null);
const selectedBankAccount = ref(null);
const date = ref(new Date().toISOString().substr(0, 10));
const voucherNo = ref(props.generateVoucher);
const cartItems = ref([]);
const chequeDate = ref(null);
const chequeNo = ref(null);
const payTo = ref(null);
const note = ref(null);

const disabledVoucherButton = ref(false);

// Computed property to check if the selected voucher type is either "bank-credit-voucher" or "bank-debit-voucher"
const shouldShowBankDetails = computed(() => {
    return (
        selectedVoucherType.value &&
        (selectedVoucherType.value.slug === "bank-credit-voucher" ||
            selectedVoucherType.value.slug === "bank-debit-voucher")
    );
});

const isEditMode = computed(() => !!props.oldVoucher);

const addToCart = (ledger) => {
    if (ledger) {
        if (cartItems.value.some((item) => item.id === ledger.id)) {
            showValidationAlert("Ledger already selected!");
        } else {
            cartItems.value.push({
                id: ledger.id,
                name: ledger.name,
                debit: 0,
                credit: 0,
                amount: 0,
            });
        }
    }
};

// Clear cart when the voucher type changes
watch(selectedVoucherType, () => {
    cartItems.value = []; // Clear the cart when the voucher type changes
    selectedLedger.value = [];
});

const removeItem = (index) => {
    cartItems.value.splice(index, 1);
};

const totalDebit = computed(() => {
    return cartItems.value.reduce(
        (sum, item) => sum + Number(item.debit || 0),
        0
    );
});

const totalCredit = computed(() => {
    return cartItems.value.reduce(
        (sum, item) => sum + Number(item.credit || 0),
        0
    );
});

const totalAmount = computed(() => {
    return cartItems.value.reduce(
        (sum, item) => sum + Number(item.amount || 0),
        0
    );
});

// Validation function
const validateForm = () => {
    if (!selectedVoucherType.value) {
        showValidationAlert("Please select a voucher type.");
        return;
    }
    if (!voucherNo.value) {
        showValidationAlert("Please enter a voucher no.");
        return;
    }
    if (!date.value) {
        showValidationAlert("Please select a voucher date.");
        return;
    }
    if (cartItems.value.length === 0) {
        showValidationAlert("Please add at least one ledger item.");
        return;
    }

    if (
        shouldShowBankDetails.value &&
        (!selectedBank.value || !selectedBankAccount.value)
    ) {
        showValidationAlert("Bank and Bank Account are required.");
        return false;
    }

    // Check if at least one of debit or credit is greater than 0
    for (const item of cartItems.value) {
        if (
            Number(item.debit) <= 0 &&
            Number(item.credit) <= 0 &&
            selectedVoucherType?.value.slug == "journal-voucher"
        ) {
            showValidationAlert(
                "At least one of Debit or Credit must be greater than 0."
            );
            return false;
        } else if (
            Number(item.amount) <= 0 &&
            selectedVoucherType?.value.slug !== "journal-voucher"
        ) {
            return false;
        }
    }

    return true;
};

const handleSubmit = async () => {
    const message = isEditMode.value
        ? "Do you want to update this voucher?"
        : "Do you want to save voucher?";
    const confirmed = await showConfirmationAlert(message);

    if (confirmed && validateForm()) {
        saveVoucher();
    }
};

const saveVoucher = () => {
    const formData = {
        voucher_id: selectedVoucherType.value?.id,
        voucher_no: voucherNo.value,
        date: date.value,
        note: note.value,
        cart_items: cartItems.value.map((item) => ({
            ledger_id: item.id,
            debit: item.debit,
            credit: item.credit,
            amount: item.amount,
        })),
    };

    if (shouldShowBankDetails.value) {
        // Bank details need to be included in the request
        formData.bank_id = selectedBank.value?.id;
        formData.bank_account_id = selectedBankAccount.value?.id;
        formData.cheque_no = chequeNo.value;
        formData.cheque_date = chequeDate.value;
        formData.pay_to = payTo.value;
    }

    disabledVoucherButton.value = true;

    isEditMode.value ? updateVoucher(formData) : createVoucher(formData);
};

const createVoucher = (formData) => {
    axios
        .post(`${baseURL}/admin/voucher-form`, formData)
        .then(() => {
            showSuccessAlert("Voucher form created successfully!");
            setTimeout(
                () => (window.location.href = `${baseURL}/admin/voucher-form`),
                1000
            );
        })
        .catch(handleError);
};

const updateVoucher = (formData) => {
    formData._method = "PUT";

    axios
        .post(`${baseURL}/admin/voucher-form/${props.oldVoucher.id}`, formData)
        .then(() => {
            showSuccessAlert("Voucher form updated successfully!");
            setTimeout(
                () => (window.location.href = `${baseURL}/admin/voucher-form`),
                1000
            );
        })
        .catch(handleError);
};

const handleError = (error) => {
    // console.error("API Error:", error);
    props.errors = error.response?.data?.errors || {
        general: ["Something went wrong!"],
    };
    showErrorAlert(
        props.errors.general?.[0] || "An unexpected error occurred."
    );
    disabledVoucherButton.value = false;
};

onMounted(async () => {
    console.log(props.oldVoucher);

    if (isEditMode.value && props.oldVoucher) {
        selectedVoucherType.value =
            props.voucherTypes.find(
                (v) => v.id === props.oldVoucher?.voucher_id
            ) || null;
        voucherNo.value = props.oldVoucher?.voucher_no;
        date.value = props.oldVoucher?.date;

        cartItems.value = await props.oldVoucher?.details.map((detail) => ({
            id: detail.ledger_id,
            name: detail.ledger.name,
            debit: detail.debit || 0,
            credit: detail.credit || 0,
            amount: detail.amount || 0,
        }));

        // Populate bank details if applicable
        if (props.oldVoucher?.bank_id) {
            selectedBank.value =
                props.banks.find((b) => b.id === props.oldVoucher?.bank_id) ||
                null;
            selectedBankAccount.value =
                props.accounts.find(
                    (a) => a.id === props.oldVoucher?.bank_account_id
                ) || null;
            chequeNo.value = props.oldVoucher.cheque_no;
            chequeDate.value = props.oldVoucher.cheque_date;
            payTo.value = props.oldVoucher.pay_to;
        }

        note.value = props.oldVoucher?.note;
    }
});
</script>
