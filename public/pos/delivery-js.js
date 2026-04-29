function flatInsert(value, chil, id) {
    var browserChildren = document.getElementById(chil).children;
    var flag = false;
    for (let i = 0; i < browserChildren.length; i++) {
        flag = browserChildren[i].value === value || flag
    }
    if (flag)
        $(id).val('0');
    else
        $(id).val('1');
}

function approxDelivery(id) {
    var url = makeAtob('approx-delivery');
    $.post(url, { id: id }, function (data, status) {
        $('#approxDeliveryModal').modal('toggle');
        $('#approx-delivery-data').html(data);
    }, "html");
}

function cancelDelivery(id) {
    var url = makeAtob('cancel-delivery');
    $.post(url, { id: id }, function (data, status) {
        if (data.stat == 1) {
            successmsg(data.msg);
            getDeliveryCollection(data.driverID);
        } else {
            errormsg(data.msg);
        }
    }, "json");
}

$(document).on('submit', '#customer-delivery-address-form', function (e) {
    e.preventDefault();
    var id = document.customer_delivery_address_form.customer_id.value;
    if (id > 0) {
        var name = document.customer_delivery_address_form.name.value;
        var mobile = document.customer_delivery_address_form.mobile.value;
        var flat_no = document.customer_delivery_address_form.flat_no.value;
        var building_no = document.customer_delivery_address_form.building_no.value;
        var block = document.customer_delivery_address_form.block.value;
        var road = document.customer_delivery_address_form.road.value;
        var area = document.customer_delivery_address_form.area.value;
        if (name == '' || name.length < 3) {
            errormsg('Please enter full name.');
            document.customer_delivery_address_form.name.focus();
            return;
        }
        if (mobile == '' || mobile.length < 6) {
            errormsg('Please enter valid mobile number.');
            document.customer_delivery_address_form.mobile.focus();
            return;
        }
        if (flat_no == '') {
            errormsg('Please enter flat number.');
            document.customer_delivery_address_form.flat_no.focus();
            return;
        }
        if (building_no == '') {
            errormsg('Please enter building number.');
            document.customer_delivery_address_form.building_no.focus();
            return;
        }
        if (block == '') {
            errormsg('Please enter block.');
            document.customer_delivery_address_form.block.focus();
            return;
        }
        if (road == '') {
            errormsg('Please enter road.');
            document.customer_delivery_address_form.road.focus();
            return;
        }
        if (area == '') {
            errormsg('Please enter area.');
            document.customer_delivery_address_form.area.focus();
            return;
        }

        gotoPosScreen(id, this);

    } else {
        errormsg('Please select customer first');
    }

});

function gotoPosScreen(id, form) {
    var url = makeAtob('set-customer-for-delivery');
    $.post(url, $(form).serialize(), function (data, status) {
        if (data.stat == 1) {
            successmsg(data.msg);
            window.location.href = data.url;
        } else if (data.stat == 2) {
            successmsg(data.msg);
            $('#customerDeliveryAddressModal').modal('toggle');
            setTimeout(() => $('#partyOrderModal').modal('toggle'), 100);
            setTimeout(() => $('#bookCalendarModal').modal('toggle'), 200);
        } else {
            errormsg(data.msg);
        }

    }, "json");
}

function selectThisCustomer(id, ele, type = 0) {
    if (type == 1) {
        var ele = ele.options[ele.selectedIndex];
    }
    if (type == 0) {
        var name = ele.getAttribute('data-name');
        var code = ele.getAttribute('data-code');
    
    }
    var address_type = ele.getAttribute('data-address_type');
    var address1 = ele.getAttribute('data-address1');
    var flat_no = ele.getAttribute('data-flat_no');
    var building_no = ele.getAttribute('data-building_no');
    var block = ele.getAttribute('data-block');
    var road = ele.getAttribute('data-road');
    var area = ele.getAttribute('data-area');
    var landmark = ele.getAttribute('data-landmark');
    var home = ele.getAttribute('data-home');
    var whatsapp = ele.getAttribute('data-whatsapp');
    var pincode = ele.getAttribute('data-pincode');
    var city = ele.getAttribute('data-city');
    var country = ele.getAttribute('data-country');
    var mobile = ele.getAttribute('data-mobile');
    var phone = ele.getAttribute('data-phone');
    var email = ele.getAttribute('data-email');
    var hour = ele.getAttribute('data-traveling_hour');
    var minute = ele.getAttribute('data-traveling_minute');
    var delivery_time = ele.getAttribute('data-delivery_time');


    if (type == 0) {
        $('#name').val(name);
        $('#customer_code').val(code);
        $('#customer_id').val(id);
    }
    $('#address_type').find('option[value="'+address_type+'"]').prop('selected',true); // not working
    $('#address1').val(address1);
    $('#flat_no').val(flat_no);
    $('#building_no').val(building_no);
    $('#block').val(block);
    $('#road_no').val(road);
    $('#area').val(area);
    $('#landmark').val(landmark);
    $('#home_no').val(home);
    $('#whatsapp').val(whatsapp);
    $('#pincode').val(pincode);
    $('#city').val(city);
    $('#country option[value="' + country + '"]').prop('selected', true);
    $('#mobile').val(mobile);
    $('#phone').val(phone);
    $('#email').val(email);
    $('#traveling_hour').val(hour);
    $('#traveling_minute').val(minute);
    $('.model_close_btn112').trigger('click');

}

$(document).on('submit', '#customerAddressSearchForm', function (e) {
    e.preventDefault();
    var url = makeAtob('search-customer-address');
    var keyword = document.customerAddressSearchForm.keyword.value;
    if (keyword.length < 3) {
        errormsg('Please enter atleast 3 characters.');
        return;
    }
    $.ajax({
        type: "POST",
        dataType: "json",
        url: url,
        data: $(this).serialize(),
        success: function (result) {
            if (result.status == 1) {
                if (result.type == 1) {
                    $('#attributes-hidden').remove();
                    $('#customer-delivery-address-form').append(result.data);
                    $('#delivery_address_list').html(atob(result.delivery_address_options));
                    selectThisCustomer(result.id, document.getElementById('attributes-hidden'));
                } else if (result.type == 2) {
                    $('#customer-address-list').html(result.data);
                    $('#selectCustAddressModal').modal('toggle');
                }
            } else {
                errormsg(result.errormsg);
            }
        }
    });
});

$(document).on('submit', '#addCustForm2', function (e) {
    e.preventDefault();
    var name = document.add_cust_form_2.name.value;
    var mobile = document.add_cust_form_2.mobile.value;
    var flat_no = document.add_cust_form_2.flat_no.value;
    var building_no = document.add_cust_form_2.building_no.value;
    var block = document.add_cust_form_2.block.value;
    var road = document.add_cust_form_2.road.value;
    var area = document.add_cust_form_2.area.value;
    if (name == '' || name.length < 3) {
        errormsg('Please enter full name.');
        document.add_cust_form_2.name.focus();
        return;
    }
    if (mobile == '' || mobile.length < 6) {
        errormsg('Please enter valid mobile number.');
        document.add_cust_form_2.mobile.focus();
        return;
    }
    if (flat_no == '') {
        errormsg('Please enter flat number.');
        document.add_cust_form_2.flat_no.focus();
        return;
    }
    if (building_no == '') {
        errormsg('Please enter building number.');
        document.add_cust_form_2.building_no.focus();
        return;
    }
    if (block == '') {
        errormsg('Please enter block.');
        document.add_cust_form_2.block.focus();
        return;
    }
    if (road == '') {
        errormsg('Please enter road.');
        document.add_cust_form_2.road.focus();
        return;
    }
    if (area == '') {
        errormsg('Please enter area.');
        document.add_cust_form_2.area.focus();
        return;
    }
    var siteurl = $(this).attr('action');
    var id = $(this).attr('id');
    var url = atob(siteurl);
    var that = $(this);

    var formData = new FormData(document.getElementById(id));

    $.ajax({
        type: "POST",
        dataType: "json",
        url: url,
        data: formData,
        success: function (response) {

            var saveStatus = response.saveStatus;
            if (saveStatus == 0) {
                var input = response.input;
                errormsg(response.errormsg);

                $('#' + input).focus();

            } else {
                var trigger = response.trigger;
                var edited = response.edited;
                var inner_form = response.inner_form;
                successmsg(response.successmsg);
                if ($('#keyword-for-party').length) {
                    $('#keyword-for-party').trigger('keyup');
                }
                $('.model_close_btn1').trigger('click');


            }

        },
        contentType: false,
        processData: false
    });

    return false;

});

function copyToWhatsapp2(number) {
    $('.whatsapp-no').val(number);
}

function resetDeiveryAddressForm() {
    document.getElementById("customer-delivery-address-form").reset();
    document.customer_delivery_address_form.customer_id.value = 0;
}

function getDeliverySchedule() {
    var url = makeAtob('get-delivery-schedule');
    $.get(url, function (data, status) {
        $('#delivery-schedule-data').html(data);
    }, "html");
}

function getDeliveryCollection(id = $('#driver-filter-select').find('option:selected').val()) {
    document.getElementById('payDeliveryCheckbox').checked = false;
    var url = makeAtob('get-delivery-collection');
    $.get(url, { id: id }, function (data, status) {
        $('#delivery-collection-data').html(data);
        totalPendingPayAmt();
    }, "html");

}

function totalPendingPayAmt() {
    var total = 0;
    $('.pending-pay-amt-input').each(function () {
        total += parseFloat(this.value);
    });
    $('#total-pending-pay-amount').val(cnvFloat(total));
}

function assignToDeliveryBoy(id,direct_delivery = 0) {
    var driver = parseInt($('#driver_id_' + id).find('option:selected').val());
    if (isNaN(driver)) {
        errormsg('Please select a driver');
        return;
    }
    var url = makeAtob('assign-driver');
    $.post(url, { id: id, driver: driver,direct_delivery:direct_delivery }, function (data, status) {
        if (data.success == 1) {
            successmsg('Driver has been assigned successfuly.');
            getDeliverySchedule();
        } else {
            errormsg(data.msg);
        }
    }, "json");
}
$(document).on('change', '#payDeliveryCheckbox', function () {
    if (this.checked == true) {
        selectsAllPay();
    } else {
        deSelectAllPay();
    }
});

function selectsAllPay() {
    var ele = document.getElementsByName('pay_check_box');
    for (var i = 0; i < ele.length; i++) {
        if (ele[i].type == 'checkbox')
            ele[i].checked = true;
    }
}

function deSelectAllPay() {
    var ele = document.getElementsByName('pay_check_box');
    for (var i = 0; i < ele.length; i++) {
        if (ele[i].type == 'checkbox')
            ele[i].checked = false;

    }
}

function payDeliveryScreen() {
    var length = $('input[type="checkbox"][name="pay_check_box"]:checked').length;
    if (length == 0) {
        errormsg('Please select a bill');
        return;
    }
    var total = 0;
    var ids = [];
    $('input[type="checkbox"][name="pay_check_box"]:checked').each(function () {
        var id = this.value;
        ids.push(id);
        total += parseFloat($('#bill_amt_' + id).val());
    });
    openLargeModalForDelivery(total, ids);
}

function openLargeModalForDelivery(total, ids) {
    resetForm();
    var final_total = cnvFloat(total);

    $('#prepared-bill-id').val(ids);
    $('#pay-cash').val(final_total);
    $('#pay-net-amount').val(final_total);
    $('#amount-received').val(final_total);
    $('#pay-cash-enabled').val(final_total);
    $('#show-pay-cash-enabled').html(final_total);
    $('#balance').val(parseFloat('0').toFixed(no_decimal));

    $('#pay-cheque-input').prop('disabled', true);
    $('#pay-credit-card-input').prop('disabled', true);
    $('#pay-debit-card-input').prop('disabled', true);

    $('#pay-cheque-input').closest('.cat').addClass('disabled');
    $('#pay-credit-card-input').closest('.cat').addClass('disabled');
    $('#pay-debit-card-input').closest('.cat').addClass('disabled');

    $('#sales-type').val(3);
    $('#largeModal').modal('toggle');

}

$(document).ready(function () {
    $('#validateNewAddressBtn').on('click', function (e) {

        var id = document.customer_delivery_address_form.customer_id.value;
        if (!id) {
            errormsg('Select Customer First.');
            document.customerAddressSearchForm.keyword.focus();
            e.preventDefault();
            return false;
        } else {
            var name = document.customer_delivery_address_form.name.value;
            var code = document.customer_delivery_address_form.code.value;
            var mobile = document.customer_delivery_address_form.mobile.value;
            var email = document.customer_delivery_address_form.email.value;
            var home = document.customer_delivery_address_form.home_number.value;
            var whatsapp = document.customer_delivery_address_form.whatsapp_number.value;
            document.add_customer_alternate_address.alter_name.value = name;
            document.add_customer_alternate_address.alter_code.value = code;
            document.add_customer_alternate_address.alter_mobile.value = mobile;
            document.add_customer_alternate_address.alter_email.value = email;
            document.add_customer_alternate_address.alter_home_number.value = home;
            document.add_customer_alternate_address.alter_whatsapp_number.value = whatsapp;
            document.add_customer_alternate_address.alter_customer_id.value = id;
            return true;
        }


    })
})

$(document).on('submit', '#add-customer-alternate-address', function (e) {
    e.preventDefault();
    var id = document.add_customer_alternate_address.alter_customer_id.value;
    if (id > 0) {
        // var name = document.add_customer_alternate_address.alter_name.value;
        var mobile = document.add_customer_alternate_address.alter_mobile.value;
        var flat_no = document.add_customer_alternate_address.alter_flat_no.value;
        var building_no = document.add_customer_alternate_address.alter_building_no.value;
        var block = document.add_customer_alternate_address.alter_block.value;
        var road = document.add_customer_alternate_address.alter_road.value;
        var area = document.add_customer_alternate_address.alter_area.value;
        // if(name == '' || name.length < 3){
        //     errormsg('Please enter full name.');
        //     document.customer_delivery_address_form.name.focus();
        //     return;
        // }
        if (mobile == '' || mobile.length < 6) {
            errormsg('Please enter valid mobile number.');
            document.customer_delivery_address_form.alter_mobile.focus();
            return;
        }
        if (flat_no == '') {
            errormsg('Please enter flat number.');
            document.customer_delivery_address_form.alter_flat_no.focus();
            return;
        }
        if (building_no == '') {
            errormsg('Please enter building number.');
            document.customer_delivery_address_form.alter_building_no.focus();
            return;
        }
        if (block == '') {
            errormsg('Please enter block.');
            document.customer_delivery_address_form.alter_block.focus();
            return;
        }
        if (road == '') {
            errormsg('Please enter road.');
            document.customer_delivery_address_form.alter_road.focus();
            return;
        }
        if (area == '') {
            errormsg('Please enter area.');
            document.customer_delivery_address_form.alter_area.focus();
            return;
        }
        var url = atob($(this).attr('action'));
        $.post(url, $(this).serialize(), function (data, status) {
            if (data.saveStatus == 1) {
                successmsg(data.successmsg);
                //  window.location.href = data.url;
                $('#delivery_address_list').html(atob(data.delivery_address_options));
                $('#createCustomerAddress').modal('toggle');
            }
            // else if(data.stat == 2){
            //     successmsg(data.msg);

            //     setTimeout( () => $('#partyOrderModal').modal('toggle') ,100);
            //     setTimeout( () => $('#bookCalendarModal').modal('toggle') ,200);
            // }
            else {
                errormsg(data.errormsg);
            }

        }, "json");

    } else {
        errormsg('Please select customer first');
    }

});

$(document).on('change', '#delivery_address_list', function () {
    // var id = $(this).find('option:selected').val();
    selectThisCustomer(0, this, 1);
})