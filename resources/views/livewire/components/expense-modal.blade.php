<?php

use Livewire\Attributes\Reactive;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use Masmerise\Toaster\Toaster;


new class extends Component {

    public $editId = null;

    public $selectorOpen = false;

    public $categories = [];
    public $accounts = [];
    public $date = null;

    #[Validate('string|max:255')]
    public $comment = '';
    #[Validate('required')]
    public $selectedCategory = null;
    #[Validate('required')]
    public $selectedAccount = null;
    public $selectedAccountCurrency = '';

    #[Validate('required|numeric|min:0.01')]
    public $amount = 0;


    public function mount()
    {
        $this->refreshData();

    }

    public function refreshData()
    {
        $this->categories = auth()->user()->categories()->get();
        $this->accounts = auth()->user()->accounts()->get();
        $this->date = Str::replace('_', 'T', now()->format('Y-m-d_H:i'));

        $this->selectedAccount = $this->accounts->first()->name ?? null;
        $this->selectedAccountCurrency = $this->accounts->firstWhere('name', $this->selectedAccount)->currency ?? '';
        $this->selectedCategory = $this->categories->first()->name ?? null;

    }

    #[\Livewire\Attributes\On(\App\Enums\Events::OpenExpenseModal->value)]
    public function openModal()
    {
        $this->selectorOpen = true;
    }

    #[\Livewire\Attributes\On(\App\Enums\Events::CloseExpenseModal->value)]
    public function closeModal()
    {
        $this->selectorOpen = false;
        $this->reset(['amount', 'date', 'comment', 'selectedCategory', 'selectedAccount', 'selectedAccountCurrency', 'editId']);
        $this->refreshData();
    }

    public function subtractOneDay()
    {
        $this->date = Str::replace('_', 'T', \Carbon\Carbon::parse($this->date)->subDay()->format('Y-m-d_H:i'));
    }

    public function addOneDay()
    {
        $this->date = Str::replace('_', 'T', \Carbon\Carbon::parse($this->date)->addDay()->format('Y-m-d_H:i'));
    }

    public function setAccount($name)
    {
        $this->selectedAccount = $name;
        $this->selectedAccountCurrency = $this->accounts->firstWhere('name', $this->selectedAccount)->currency ?? '';
    }

    public function setCategory($name)
    {
        $this->selectedCategory = $name;
    }


    public function createNewAccount()
    {
        $this->redirect(route('dashboard.settings.accounts.create'));
    }

    public function createNewCategory()
    {
        $this->redirect(route('dashboard.settings.categories.create'));
    }

    public function openCategorySelectorModal()
    {
        $this->dispatch(\App\Enums\Events::OpenCategorySelectorModal->value);
    }

    public function openAccountSelectorModal()
    {
        $this->dispatch(\App\Enums\Events::OpenAccountSelectorModal->value);
    }

    #[\Livewire\Attributes\On(\App\Enums\Events::ExpenseCategorySelected->value)]
    public function categorySelected($params)
    {
        $this->selectedCategory = $params['category'];
    }

    #[\Livewire\Attributes\On(\App\Enums\Events::ExpenseAccountSelected->value)]
    public function accountSelected($params)
    {
        $this->selectedAccount = $params['account'];
        $this->selectedAccountCurrency = $this->accounts->firstWhere('name', $this->selectedAccount)->currency ?? '';
    }

    #[\Livewire\Attributes\On(\App\Enums\Events::ExpenseStartEdit->value)]
    public function startEdit($id)
    {
        $this->editId = $id;

        $expense = auth()->user()->entries()->find($this->editId);
        if ($expense) {
            $this->amount = $expense->amount;

            $this->date = Str::replace(' ', 'T', $expense->date);
            $this->comment = $expense->comment;
            $this->selectedCategory = $expense->category()->name;
            $this->selectedAccount = $expense->account()->name;
            $this->selectedAccountCurrency = $expense->account()->currency;
        }
        $this->openModal();
    }

    public function saveExpense()
    {

        if (Str::contains($this->amount, ['+', '-', '*', '/', '='])) {
            try {
                $this->amount = eval('return ' . $this->amount . ';');
            } catch (Throwable $e) {
                //remove all symbols from the amount
                $this->amount = preg_replace('/[^\d.,]/', '', $this->amount);
            }
        }
        $this->withValidator(function ($validator) {
            if ($validator->fails()) {
                $errors = $validator->errors()->toArray();

                Toaster::error('Validation failed: ' . implode(', ', array_map(function ($error) {
                    return implode(', ', $error);
                }, $errors)));
            }
        })->validate([
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required',
            'comment' => 'nullable|string|max:255',
            'selectedCategory' => 'required|string|max:255',
            'selectedAccount' => 'required|string|max:255',
        ]);



        $selectedCategoryId = $this->categories->firstWhere('name', $this->selectedCategory)->id ?? null;
        $selectedAccountId = $this->accounts->firstWhere('name', $this->selectedAccount)->id ?? null;

        if($this->editId) {
            $expense = auth()->user()->entries()->find($this->editId);
            if (!$expense) {
                Toaster::error('Expense not found');
                return;
            }
            $expense->update([
                'amount' => $this->amount,
                'date' => Str::replace('_', ' ', $this->date),
                'comment' => $this->comment,
                'category_id' => $selectedCategoryId,
                'account_id' => $selectedAccountId,
            ]);
            Toaster::success('Expense updated successfully');
            $this->dispatch(\App\Enums\Events::EntryUpdated->value, ['id' => $expense->id]);
            $this->closeModal();
            $this->dispatch(\App\Enums\Events::AccountUpdated->value, ['id' => $expense->account_id]);
            return;
        }


        $expense = auth()->user()->entries()->create([
            'type' => 'expense',
            'amount' => $this->amount,
            'date' => Str::replace('_', ' ', $this->date),
            'comment' => $this->comment,
            'category_id' => $selectedCategoryId,
            'account_id' => $selectedAccountId,
        ]);


        $this->closeModal();
        $this->dispatch(\App\Enums\Events::AccountUpdated->value, ['id' => $expense->account_id]);
        Toaster::success('Expense saved successfully');
    }


}; ?>

<div

>

    <livewire:components.category-selector-modal
        :selectedCategory="$selectedCategory"
        onSelect="{{\App\Enums\Events::ExpenseCategorySelected->value}}"
    />

    <livewire:components.account-selector-modal
        :selectedAccount="$selectedAccount"
        onSelect="{{\App\Enums\Events::ExpenseAccountSelected->value}}"
    />

    @if($selectorOpen)
        <div
            {{--wire:transition.origin.bottom--}}
            wire:click.self="closeModal" style="background: rgba(0,0,0,0.3)"
            class=" fixed z-[1002] top-0 let-0 right-0 bottom-0 w-full h-full flex flex-col justify-between">
            <div></div>
            <div class="p-4 pb-8 bg-neutral-800 rounded-t-xl relative bottom-0">
                <div class="flex flex-row justify-between items-center">
                    <span class=" block text-white">Expense</span>
                    <div class="flex flex-row justify-center items-center">
                        <x-fas-chevron-left class="text-blue-500 w-8 h-8 cursor-pointer p-2 mx-2"
                                            wire:click="subtractOneDay"/>

                        <div class="w-20 text-blue-500 text-center">
                            <input type="datetime-local"
                                   id="expense-date"
                                   class="w-32 bg-red-500 absolute h-10 opacity-0"
                                   style="margin-left: -30px"
                                   name="meeting-time" wire:model.live="date"/>
                            <span class="text-sm text-center"
                                  @click="
                                        const picker = document.getElementById('expense-date');
                                        if (picker.showPicker) {
                                            picker.showPicker();
                                        } else {
                                            // iOS Safari fallback
                                            picker.click();
                                        }
                                  "
                            >
                                {{\Carbon\Carbon::parse($date)->format('d.m.Y')}}
                                <br/>
                                {{\Carbon\Carbon::parse($date)->format('H:i')}}
                            </span>
                        </div>

                        <x-fas-chevron-right class="text-blue-500 w-8 h-8 cursor-pointer p-2 mx-2"
                                             wire:click="addOneDay"/>
                    </div>


                </div>
                <div class="flex flex-row">
                    <div class="flex flex-row scroll-hidden overflow-x-auto gap-2 mt-4 h-7"
                         style="width: calc(100% - 40px)">
                        @foreach($accounts as $account)
                            @if($account['name'] === $selectedAccount)
                                <button class="text-sm border-[1px] px-2 mb-1 rounded text-white"
                                        style="border-color: {{$account['color']}};background-color: {{$account['color']}}">
                                    {{$account['name']}}
                                </button>
                            @else
                                <button wire:click="setAccount('{{$account['name']}}')"
                                        class="mb-1 text-sm border-[1px] px-2 rounded"
                                        style="border-color: {{$account['color']}};color: {{$account['color']}}">
                                    {{$account['name']}}
                                </button>
                            @endif

                        @endforeach
                        <button wire:click="createNewAccount"
                                class="mb-1 text-sm border-[1px] px-2 rounded border-dotted"
                                style="border-color: gray;color: gray">

                            <x-dynamic-component component="fas-plus" class="w-3 h-3 inline-block mr-1"/>
                            Stwórz konto
                        </button>
                    </div>
                    <x-fas-list class="w-4 h-4 text-neutral-500 cursor-pointer ml-5 mt-5"
                                wire:click="openAccountSelectorModal"/>
                </div>

                <div class="flex flex-row">
                    <div class="flex flex-row overflow-x-scroll gap-2 mt-4 h-8" style="width: calc(100% - 40px)">
                        @foreach($categories as $category)
                            @if($category['name'] === $selectedCategory)
                                <button class="text-sm border-[1px] px-2 mb-2 rounded-full text-white flex flex-row"
                                        style="border-color: {{$category['color']}};background-color: {{$category['color']}}">
                                    <x-dynamic-component :component="$category['icon']"
                                                         class="w-3 h-3 inline-block mt-1 mr-1"/>
                                    {{$category['name']}}
                                </button>
                            @else
                                <button wire:click="setCategory('{{$category['name']}}')"
                                        class="mb-2 text-sm border-[1px] px-2 rounded-full flex flex-row"
                                        style="border-color: #404040;color: {{$category['color']}}">
                                    <x-dynamic-component :component="$category['icon']"
                                                         class="w-3 h-3 inline-block mt-1 mr-1"/>
                                    {{$category['name']}}
                                </button>

                            @endif

                        @endforeach
                        <button wire:click="createNewCategory"
                                class="mb-2 text-sm border-[1px] px-2 rounded-full flex flex-row border-dotted text-nowrap"
                                style="border-color: gray;color: gray">

                            <x-dynamic-component component="fas-plus" class="w-3 h-3 inline-block mt-1 mr-1"/>
                            <div>
                                Stwórz kategorię
                            </div>
                        </button>
                    </div>
                    <x-fas-list class="w-4 h-4 text-neutral-500 cursor-pointer ml-5 mt-5"
                                wire:click="openCategorySelectorModal"/>
                </div>
                <div>
                    <textarea
                        x-data
                        x-ref="textarea"
                        wire:model="comment"
                        rows="1"
                        class="border rounded w-full p-2 resize-none overflow-hidden border-[1px] border-neutral-700 rounded-lg py-2 px-3 block w-full text-white"
                        x-on:input="$refs.textarea.style.height = 'auto'; $refs.textarea.style.height = $refs.textarea.scrollHeight + 'px';"
                        placeholder="Comment..."
                    ></textarea>
                </div>
                <div class="flex flex-row">
                    <div class="relative" style="width: calc(100% - 8px - 8px - 44px - 44px)">
                        <input
                            x-data
                            class="border rounded w-full p-2 resize-none overflow-hidden border-[1px] border-neutral-700 rounded-lg py-2 pl-3 pr-12  block w-full text-white mt-2"
                            {{--                            value="100,20"--}}
                            wire:model="amount"
                            inputmode="numeric"
                            id="amountInput"
                            oninput="sanitizeAmountExpr(this)"
                            onblur="finalizeAmount(this)"

                        />
                        <div class="absolute right-3 top-4.5 text-neutral-400 text-sm">
                            {{$selectedAccountCurrency}}
                        </div>
                    </div>
                    <div class="border-neutral-700 border-[1px] rounded-lg cursor-pointer mt-2 w-11 h-11 ml-2">
                        <x-fas-paperclip class="w-6 h-6 text-neutral-500 m-2"/>
                    </div>
                    <div class="bg-blue-600  rounded-lg mt-2 w-11 h-11 ml-2 cursor-pointer"
                         @click="sanitizeAmountExpr(document.getElementById('amountInput'));$wire.saveExpense()"
                    >
                        <x-fas-check class="w-6 h-6 text-white m-2.5 "/>
                    </div>

                </div>
                <div class="shadow-black shadow-sm w-full h-54 mt-2 rounded-xl p-2">
                    <div class="grid grid-cols-5 text-center text-neutral-600">
                        @foreach(['/','*','-','+','='] as $symbol)
                            <div class="flex flex-col justify-center items-center h-full py-2"
                                 {{--                                on click, add symbol to input--}}
                                 @click="document.getElementById('amountInput').value += '{{$symbol}}';
                                    document.getElementById('amountInput').dispatchEvent(new Event('input'))"
                            >
                                {{$symbol}}
                            </div>

                        @endforeach
                    </div>

                    <div class="grid grid-cols-3 text-center text-neutral-600">
                        @foreach(['1','2','3','4','5','6','7','8','9',',','0','←'] as $number)
                            <div @click="'{{$number}}' != '←' ? document.getElementById('amountInput').value += '{{$number}}' :
                                    document.getElementById('amountInput').value = document.getElementById('amountInput').value.slice(0, -1);
                                    document.getElementById('amountInput').dispatchEvent(new Event('input'))"
                                 class="flex flex-col justify-center items-center h-full py-2
                                {{is_numeric($number) ? 'text-white': ''}}
                            ">
                                {{$number}}
                            </div>

                        @endforeach
                    </div>

                </div>

            </div>


        </div>

    @endif

</div>


@once
    <script>
        /*function sanitizeAmount(el) {
            const prev = el.value;
            const caret = el.selectionStart;

            // 1) keep only digits and separators
            let v = prev.replace(/[^\d.,]/g, "");

            //remove all zeros from the beginning
            v = v.replace(/^0+(?=\d)/, "");


            // 2) unify separators to dot, keep only the first one
            //    (accept both "," and ".")
            if (v) {
                // replace commas with dots to simplify handling
                v = v.replace(/,/g, ".");
                // allow only one dot
                const firstDot = v.indexOf(".");
                if (firstDot !== -1) {
                    // remove any further dots
                    v = v.slice(0, firstDot + 1) + v.slice(firstDot + 1).replace(/\./g, "");
                }
                // don't start with a dot -> prefix 0
                if (v.startsWith(".")) v = "0" + v;
            }

            // 3) limit to two decimals if present
            if (v.includes(".")) {
                const [intPart, fracPart] = v.split(".");
                v = intPart + "." + (fracPart ?? "").slice(0, 2);
            }

            // write back only if changed
            if (v !== prev) {
                // naive caret preservation (good enough for most cases)
                const delta = v.length - prev.length;
                el.value = v;
                const newPos = Math.max(0, caret + delta);
                requestAnimationFrame(() => el.setSelectionRange(newPos, newPos));
            }
        }*/
        function sanitizeAmountExpr(el) {
            const prev = el.value;

            // normalize: remove spaces, accept digits ops and separators; commas -> dots
            const raw = prev.replace(/\s+/g, '').replace(/,/g, '.').replace(/[^0-9.+\-*/=]/g, '');

            //remove leading zeros
            const leadingZeros = raw.match(/^0+(?=\d)/);
            if (leadingZeros) {
                el.value = raw.replace(leadingZeros[0], '');
            }

            let firstChar = raw.charAt(0);
            if (/[+\-*/]/.test(firstChar)) {
                el.value = raw.slice(1);
            }


            let left = '', right = '', op = null;
            let decL = false, decR = false;   // decimal point present?
            let decDL = 0, decDR = 0;      // decimal digits count
            let onRight = false;

            function pushDigit(isRight, d) {
                if (isRight) {
                    if (decR && decDR >= 2) return;
                    if (decR) decDR++;
                    right += d;
                } else {
                    if (decL && decDL >= 2) return;
                    if (decL) decDL++;
                    left += d;
                }
            }

            function pushDot(isRight) {
                if (isRight) {
                    if (!decR) {
                        decR = true;
                        if (right === '') right = '0';
                        right += '.';
                    }
                } else {
                    if (!decL) {
                        decL = true;
                        if (left === '') left = '0';
                        left += '.';
                    }
                }
            }

            function fmt(num) {
                const fixed = (Math.round(num * 100) / 100).toFixed(2);
                return fixed.replace(/\.00$/, '').replace(/(\.\d)0$/, '$1');
            }

            function compute() {
                if (!op || right === '' || right === '.' || left === '' || left === '.') return false;
                const a = parseFloat(left), b = parseFloat(right);
                if (!isFinite(a) || !isFinite(b)) return false;
                if (op === '/' && b === 0) return false;
                const res = ({'+': a + b, '-': a - b, '*': a * b, '/': a / b})[op];
                const out = fmt(res);
                // reset to result on the left, ready for next op
                left = out;
                right = '';
                op = null;
                decL = left.includes('.');
                decDL = decL ? left.split('.')[1].length : 0;
                decR = false;
                decDR = 0;
                onRight = false;
                return true;
            }

            for (const ch of raw) {
                if (ch >= '0' && ch <= '9') {
                    pushDigit(onRight, ch);
                    continue;
                }
                if (ch === '.') {
                    pushDot(onRight);
                    continue;
                }
                if (ch === '=') {
                    compute();
                    continue;
                }
                if (/[+\-*/]/.test(ch)) {
                    if (op === null) {
                        op = ch;
                        onRight = true;
                    } else {
                        // new operator: compute if right side is a real number, else just replace operator
                        if (right && right !== '.') {
                            compute();
                            op = ch;
                            onRight = true;
                        } else {
                            op = ch;
                        } // replace operator
                    }
                }
            }

            const out = left + (op ? op + right : '');
            if (out !== prev) {
                el.value = out;
                requestAnimationFrame(() => {
                    const end = el.value.length;
                    el.setSelectionRange(end, end);
                });
            }
            firstChar = el.value.charAt(0);
            if (/[+\-*/]/.test(firstChar)) {
                el.value = el.value.slice(1);
            }

            //replace comma with dot
            el.value = el.value.replace(/,/g, '.');

        }

        // On blur/Enter, collapse to a single number if we have A op B
        function finalizeAmount(el) {
            // first make sure current text is sanitized
            sanitizeAmountExpr(el);
            const v = el.value;
            const m = v.match(/[+\-*/]/);
            if (!m) return;

            const op = m[0];
            const [a, b] = v.split(op);
            if (!b || b === '.') return; // incomplete expression

            // trigger compute by virtually appending '=' once
            el.value = v + '=';
            sanitizeAmountExpr(el);
        }


    </script>
@endonce
