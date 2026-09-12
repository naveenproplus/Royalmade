<script>
    function bindAddressChoices(el) {
        if (!el || typeof Choices === 'undefined') {
            return null;
        }
        if (el.choicesInstance) {
            return el.choicesInstance;
        }
        el.choicesInstance = new Choices(el, {
            searchEnabled: true,
            shouldSort: false,
            itemSelectText: '',
            allowHTML: false
        });
        return el.choicesInstance;
    }

    function replaceSelectOptions(select, placeholder, items, selected) {
        const instance = select ? select.choicesInstance : null;
        const options = [{ value: '', label: placeholder, selected: !selected }];

        (items || []).forEach(function (item) {
            options.push({
                value: String(item.value),
                label: item.label,
                selected: selected !== '' && selected != null && String(item.value) === String(selected),
                customProperties: item.meta || {}
            });
        });

        if (instance) {
            instance.clearStore();
            instance.setChoices(options, 'value', 'label', true);
            if (selected) {
                instance.setChoiceByValue(String(selected));
            }
            return;
        }

        const $select = $(select);
        $select.empty().append($('<option>', { value: '', text: placeholder }));
        options.slice(1).forEach(function (option) {
            const $option = $('<option>', { value: option.value, text: option.label });
            if (option.selected) {
                $option.prop('selected', true);
            }
            if (option.customProperties && option.customProperties.pincode) {
                $option.attr('data-pincode', option.customProperties.pincode);
            }
            $select.append($option);
        });
    }

    function setSelectDisabled(select, disabled) {
        if (select && select.choicesInstance) {
            if (disabled) {
                select.choicesInstance.disable();
            } else {
                select.choicesInstance.enable();
            }
            return;
        }
        $(select).prop('disabled', disabled);
    }

    $(document).ready(function() {
        if (typeof jQuery === 'undefined' || !$('#state').length) {
            return;
        }

        ['state', 'district', 'city', 'pincode'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) {
                bindAddressChoices(el);
            }
        });

        setTimeout(function() {
            var stateVal = $('#state').val();
            if (!stateVal && $('#state').prop('required')) {
                const stateEl = document.getElementById('state');
                if (stateEl && stateEl.choicesInstance) {
                    stateEl.choicesInstance.setChoiceByValue('28');
                } else {
                    $('#state').val('28');
                }
            }
        }, 100);
    });

    const getDistricts = () => {
        const districtEl = document.getElementById('district');
        if (!districtEl) {
            return;
        }

        let districtID = $('#district').attr('data-selected');
        let stateID = $('#state').val();

        replaceSelectOptions(districtEl, 'Select a District', [], '');

        if (stateID) {
            setSelectDisabled(districtEl, true);
            $.ajax({
                url:"{{route('getDistricts')}}",
                type: 'GET',
                dataType: 'json',
                data: { 'state_id':stateID },
                success: function(response) {
                    const items = (response || []).map(function(item) {
                        return { value: item.id, label: item.name };
                    });
                    replaceSelectOptions(districtEl, 'Select a District', items, districtID);
                    setSelectDisabled(districtEl, false);
                },
                error: function() {
                    setSelectDisabled(districtEl, false);
                },
            });
        }

        getPincodes();
        getCities();
    }

    const getCities = () => {
        const cityEl = document.getElementById('city');
        if (!cityEl) {
            return;
        }

        let cityID = $('#city').attr('data-selected');
        let districtID = $('#district').val() ? $('#district').val() : $('#district').data('selected');

        replaceSelectOptions(cityEl, 'Select a City', [], '');

        if (districtID) {
            setSelectDisabled(cityEl, true);
            $.ajax({
                url:"{{route('getCities')}}",
                type: 'GET',
                dataType: 'json',
                data: { 'district_id':districtID },
                success: function(response) {
                    const items = (response || []).map(function(item) {
                        return { value: item.id, label: item.name, meta: { pincode: item.pincode_id } };
                    });
                    replaceSelectOptions(cityEl, 'Select a City', items, cityID);
                    setSelectDisabled(cityEl, false);
                },
                error: function() {
                    setSelectDisabled(cityEl, false);
                },
            });
        }
    }

    const getPincodes = () => {
        const pincodeEl = document.getElementById('pincode');
        if (!pincodeEl) {
            return;
        }

        let SelectedPincode = $('#pincode').attr('data-selected');
        let districtID = $('#district').val() ? $('#district').val() : $('#district').data('selected');

        replaceSelectOptions(pincodeEl, 'Select a Pincode', [], '');

        if (districtID) {
            setSelectDisabled(pincodeEl, true);
            $.ajax({
                url:"{{route('getPinCodes')}}",
                type: 'GET',
                dataType: 'json',
                data: { 'district_id': districtID },
                success: function(response) {
                    const items = (response || []).map(function(item) {
                        return { value: item.id, label: item.code };
                    });
                    replaceSelectOptions(pincodeEl, 'Select a Pincode', items, SelectedPincode);
                    setSelectDisabled(pincodeEl, false);
                },
                error: function() {
                    setSelectDisabled(pincodeEl, false);
                },
            });
        }
    }

    $(document).ready(function () {
        if (typeof jQuery === 'undefined' || !$('#state').length) {
            return;
        }

        $('#state').on('change', () => getDistricts());

        $('#district').on('change', () => {
            getCities();
            getPincodes();
        });

        $('#city').on('change', function () {
            const selectedOption = $(this).find(':selected');
            const pincode = selectedOption.data('pincode');
            if (!pincode) return;
            const pincodeEl = document.getElementById('pincode');
            if (pincodeEl && pincodeEl.choicesInstance) {
                pincodeEl.choicesInstance.setChoiceByValue(String(pincode));
            } else {
                $('#pincode').val(pincode);
            }
        });
    });
</script>
