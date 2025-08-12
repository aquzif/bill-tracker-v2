<?php

namespace App\Enums;

enum Events: string
{

    case GoToStatistics = 'go_to_statistics';
    case UpdateCategoryIcon = 'update_category_icon';
    case UpdatedAccountCurrency = 'updated_account_currency';
    case CreateNewCategory = 'create_new_category';
    case CreateNewAccount = 'create_new_account';
    case ToggleDeleteCategory = 'toggle_delete_category';
    case OpenExpenseModal = 'open_expense_modal';
    case OpenIncomeModal = 'open_income_modal';
    case OpenTransferModal = 'open_transfer_modal';
    case OpenReceiptModal = 'open_receipt_modal';
    case CloseExpenseModal = 'close_expense_modal';
    case CloseIncomeModal = 'close_income_modal';
    case CloseTransferModal = 'close_transfer_modal';
    case CloseReceiptModal = 'close_receipt_modal';

    case OpenCategorySelectorModal = 'open_category_selector_modal';
    case CloseCategorySelectorModal = 'close_category_selector_modal';

    case OpenAccountSelectorModal = 'open_account_selector_modal';
    case CloseAccountSelectorModal = 'close_account_selector_modal';

    case ExpenseCategorySelected = 'expense_category_selected';
    case ExpenseAccountSelected = 'expense_account_selected';
    case ExpenseStartEdit = 'expense_start_edit';
    case EntryUpdated = 'entry_updated';
    case AccountUpdated = 'account_updated';

}
