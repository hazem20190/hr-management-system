$(document).on('click', '.removeRow', function () {
    $(this).closest('tr').remove();
});

$(document).ready(function () {
    loadDecimals();
});
$(document).on('mousedown', '.typeahead, .typeahead li', function (e) {
    e.preventDefault();
});
jQuery('body').on('click', '.addBtnSupplier', function () {
    return erp_on_supplier(this);
});
$(document).ready(function () {
    $('#booking-gl').multiselect({
        buttonWidth: '100%',
        enableFiltering: true,
        numberDisplayed: 1,
        enableCaseInsensitiveFiltering: true,
        maxHeight: 230,
        onChange: function (option) {

        }
    });
    $('#booking-gl').hide();
});
function erp_on_product_item(obj) {
    $('#product_input').show();
    $('#btnGroup').hide();
    $('#product').focus();
    initTypeahead();
}

$('#product').off('blur');
function initTypeahead() {

    $('#product').typeahead({
        source: function (query, process) {
            if (!query || query.trim().length < 1) {
                return process([]);
            }
            map = {};
            var data_url = $("#product").attr("data-url");

            $.get(data_url, {
                query: query,
                type: $("#product").data("type"),
                phased_out: '0',
            }, function (data) {

                let objects = [];

                $.each(data, function (i, object) {
                    if (object.label) {
                        map[object.label] = object;
                        objects.push(object.label);
                    }
                });

                process(objects);
            });
        },

        matcher: function () {
            return true;
        },

        autoSelect: true,
        minLength: 1,
        items: 100,
        showHintOnFocus: true,

        updater: function (item) {
            erp_addItems(map[item]);
            setTimeout(() => {
                $('#product').val('');
            }, 0);

            return item;
        }
    });

}
$('#product').on('keydown', function (e) {
    var $list = $(this).siblings('.typeahead').find('.typeahead');
    var $active = $list.find('.active');
    var index;
    switch (e.keyCode) {
        case 38: // Up arrow
            e.preventDefault();
            if ($active.length) {
                $active.removeClass('active');
                $active.prev('.typeahead').addClass('active');
            } else {
                $list.last().addClass('active');
            }
            break;
        case 40: // Down arrow
            e.preventDefault();
            if ($active.length) {
                $active.removeClass('active');
                $active.next('.typeahead').addClass('active');
            } else {
                $list.first().addClass('active');
            }
            break;
    }
    var $container = $(this).siblings('.typeahead');
    var $activeItem = $container.find('.active');
    if ($activeItem.length) {
        $container.scrollTop($activeItem.position().top + $container.scrollTop() - $container.height() / 2);
    }
});

function erp_expand_table_status() {
    var tableOn = 0;
    var discount = $('.discount_proportion').val();
    var expense = $('.addcost_proportion').val();
    if (discount != 0) {
        tableOn = 1;
        $('.ind').show();
    } else {
        $('.ind').hide();
    }
    if (expense != 0) {
        tableOn = 1;
        $('.costing').show();
    } else {
        $('.costing').hide();
    }
    if (tableOn == 1) {
        $('.expandBtn').show();
    } else {
        $('.expandBtn').hide();
    }
}




function erp_on_supplier(obj) {
    $('#supplier_input').css('display', 'flex');
    $('#supplier_info').hide();
    $('#btnGroupSupplier').hide();
    $('#supplier').focus();
}
jQuery('body').on('focus', '#addBtn', function () {

    if (!supplierFound()) {
        toastr.error("Select Supplier First");
        return;
    } else {
        return erp_on_product_item(this);
    }
});
function supplierFound() {
    var flag = false;
    if ($('#supplier_id').val() > 0) {
        flag = true;
    }
    return flag;
}
let uniqueRowId = 1;

function erp_addItems(item) {

    let table = $('#item_table tbody');

    // ✅ مهم: بدون reset
    let currentId = uniqueRowId++;

    let rowCount = table.find('tr').length;

    let name = item.name || '';
    let sku = item.sku || '';
    let price = item.price || 0;
    let discount = item.discount || 0;
    let vat_amount = item.vat_amount || 0;
    let vat = item.vat || 0;
    let qty = 1;

    let variationOptions = '';

    if (item.variations && item.variations.length) {
        item.variations.forEach(v => {
            variationOptions += `<option value="${v}">${v}</option>`;
        });
    }

    let total = qty * (price - discount);
    let unit_price = price - discount;
    let total_vat = vat_amount * qty;
    let total_incl_vat = total + total_vat;
    let row = `
<tr data-row="${currentId}">
     <input type="hidden"
            readonly
            class="form-control form-control-sm"
            name="items[${currentId}][id]"
            value="${item.id}">
    <td>${rowCount + 1}</td>
    <td class="text-center">${sku}</td>
    <td class="text-center">${name}</td>
    
    <td>
        <select
            class="form-control form-control-sm unit-guid"
            data-id="${currentId}"
            data-row="${currentId}"
            name="items[${currentId}][variation]">
            ${variationOptions}
        </select>
    </td>

    <td>
        <input type="number"
            class="form-control form-control-sm qty text-right"
            data-id="${currentId}"
            name="items[${currentId}][qty]"
            value="${qty}"
            onkeyup="updateQty(${currentId})"
            onchange="updateQty(${currentId})">
    </td>

    <td>
        <input type="number"
            class="form-control form-control-sm price text-right"
            data-id="${currentId}"
            name="items[${currentId}][price]"
            value="${formatNumber(price)}"
            onkeyup="updateQty(${currentId})"
            onchange="updateQty(${currentId})">
    </td>

    <td>
        <input type="number"
            class="form-control form-control-sm discount text-right"
            data-id="${currentId}"
            name="items[${currentId}][discount]"
            value="${formatNumber(discount)}"
            onkeyup="updateQty(${currentId})"
            onchange="updateQty(${currentId})">
    </td>

    <td class="unit_price">
        <input type="number"
            readonly
            class="form-control form-control-sm"
            name="items[${currentId}][unit_price]"
            value="${formatNumber(unit_price)}">
    </td>

    <td class="total">
        <input type="number"
            readonly
            class="form-control form-control-sm"
            name="items[${currentId}][total]"
            value="${formatNumber(total)}"> 
    </td>
    <td class="vat">
        <input type="number"
            readonly
            class="form-control form-control-sm"
            name="items[${currentId}][vat]"
            value="${formatNumber(vat)}">
    </td>

    <td class="vat_amount">
        <input type="number"
            readonly
            class="form-control form-control-sm"
            name="items[${currentId}][vat_amount]"
            value="${formatNumber(vat_amount)}">

        <input type="hidden"
            class="main_vat_amount"
            name="items[${currentId}][main_vat_amount]"
            value="${formatNumber(vat_amount)}">
    </td>

    <td class="total_incl_vat">
        <input type="number"
            readonly
            class="form-control form-control-sm"
            name="items[${currentId}][total_incl_vat]"
            value="${formatNumber(total_incl_vat)}">
    </td>

    <td>
        <div class="d-flex align-items-center gap-1">
            <button type="button"
                class="btn btn-secondary btn-sm copyRemark"
                style="padding:2px 6px; line-height:1; min-width:auto;">
                C
            </button>

            <input type="text"
                class="form-control remark-input"
                name="items[${currentId}][remark]"
                id="remark_${currentId}">
        </div>
    </td>

    <td>
        <button type="button" class="btn btn-danger removeRow">X</button>
    </td>

</tr>
`;
    table.append(row);
}

function updateQty(id) {

    let row = $(`[data-row="${id}"]`);

    let qty = parseFloat(row.find('.qty').val()) || 0;
    let price = parseFloat(row.find('.price').val()) || 0;
    let discount = parseFloat(row.find('.discount').val()) || 0;
    let main_vat_amount = parseFloat(row.find('.main_vat_amount').val()) || 0;

    let unit_price = price - discount;
    let total = qty * unit_price;
    let total_vat = qty * main_vat_amount;
    let total_incl_vat = total + total_vat;

    row.find('.unit_price input').val(formatNumber(unit_price));
    row.find('.total input').val(formatNumber(total));
    row.find('.vat_amount input').val(formatNumber(total_vat));
    row.find('.total_incl_vat input').val(formatNumber(total_incl_vat));
}
let companyDecimals = 2;
function loadDecimals() {
    let url = $('#decimal_route').val();
    return $.get(url, function (res) {
        companyDecimals = res.decimals || 2;
    });
}
function formatNumber(value) {

    let num = parseFloat(value) || 0;

    return num.toFixed(companyDecimals);
}

$(document).on('click', '.copyRemark', function () {
    let currentRow = $(this).closest('tr');
    let prevRow = currentRow.prev('tr');

    if (!prevRow.length) return;

    let prevInput = prevRow.find('.remark-input');
    let currentInput = currentRow.find('.remark-input');

    currentInput.val(prevInput.val());
}); 
