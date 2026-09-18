<script>
    const cityPincodeMap = {};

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
        const options = [{ value: '', label: placeholder, selected: !selected, placeholder: true }];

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
            syncOptionMeta(select, options);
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

    function syncOptionMeta(select, options) {
        (options || []).forEach(function (option) {
            if (!option.value || !option.customProperties || !option.customProperties.pincode) {
                return;
            }
            const native = select.querySelector('option[value="' + String(option.value).replace(/"/g, '\\"') + '"]');
            if (native) {
                native.setAttribute('data-pincode', option.customProperties.pincode);
            }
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

    function rememberCityPincodes(items) {
        Object.keys(cityPincodeMap).forEach(function (key) {
            delete cityPincodeMap[key];
        });
        (items || []).forEach(function (item) {
            if (!item.pincode_id) {
                return;
            }
            cityPincodeMap[String(item.id)] = {
                id: String(item.pincode_id),
                code: item.pincode && item.pincode.code ? String(item.pincode.code) : String(item.pincode_id)
            };
        });
    }

    function pincodeOptionExists(pincodeEl, pincodeId) {
        if (!pincodeEl || !pincodeId) {
            return false;
        }
        return Array.from(pincodeEl.options).some(function (option) {
            return String(option.value) === String(pincodeId);
        });
    }

    function selectPincode(pincodeId, pincodeCode) {
        const pincodeEl = document.getElementById('pincode');
        if (!pincodeEl || !pincodeId) {
            return false;
        }

        const value = String(pincodeId);
        if (!pincodeOptionExists(pincodeEl, value)) {
            const label = pincodeCode ? String(pincodeCode) : value;
            if (pincodeEl.choicesInstance) {
                pincodeEl.choicesInstance.setChoices([{ value: value, label: label, selected: true }], 'value', 'label', false);
            } else {
                $(pincodeEl).append($('<option>', { value: value, text: label, selected: true }));
            }
        }

        if (pincodeEl.choicesInstance) {
            pincodeEl.choicesInstance.setChoiceByValue(value);
        } else {
            $(pincodeEl).val(value);
        }

        $(pincodeEl).attr('data-selected', value);
        return String(pincodeEl.value) === value || pincodeOptionExists(pincodeEl, value);
    }

    function mappedPincodeForCity(cityId) {
        if (!cityId) {
            return null;
        }
        return cityPincodeMap[String(cityId)] || null;
    }

    function applyMappedPincode() {
        const cityEl = document.getElementById('city');
        const pincodeEl = document.getElementById('pincode');
        if (!cityEl || !pincodeEl) {
            return;
        }

        const cityId = cityEl.value || $(cityEl).val();
        const mapped = mappedPincodeForCity(cityId);
        if (!mapped) {
            return;
        }

        if (!selectPincode(mapped.id, mapped.code)) {
            pincodeEl.dataset.pendingPincode = mapped.id;
            pincodeEl.dataset.pendingPincodeCode = mapped.code || '';
            return;
        }

        delete pincodeEl.dataset.pendingPincode;
        delete pincodeEl.dataset.pendingPincodeCode;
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

        const cityEl = document.getElementById('city');
        if (cityEl) {
            cityEl.addEventListener('addItem', function () {
                applyMappedPincode();
            });
        }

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

        rememberCityPincodes([]);
        replaceSelectOptions(cityEl, 'Select a City', [], '');

        if (districtID) {
            setSelectDisabled(cityEl, true);
            $.ajax({
                url:"{{route('getCities')}}",
                type: 'GET',
                dataType: 'json',
                data: { 'district_id':districtID },
                success: function(response) {
                    rememberCityPincodes(response || []);
                    const items = (response || []).map(function(item) {
                        return {
                            value: item.id,
                            label: item.name,
                            meta: {
                                pincode: item.pincode_id,
                                pincode_code: item.pincode && item.pincode.code ? item.pincode.code : null
                            }
                        };
                    });
                    replaceSelectOptions(cityEl, 'Select a City', items, cityID);
                    setSelectDisabled(cityEl, false);
                    applyMappedPincode();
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

        const mapped = mappedPincodeForCity($('#city').val() || $('#city').attr('data-selected'));
        let SelectedPincode = pincodeEl.dataset.pendingPincode
            || (mapped ? mapped.id : null)
            || $('#pincode').attr('data-selected');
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
                    applyMappedPincode();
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
            $('#city').attr('data-selected', '');
            $('#pincode').attr('data-selected', '');
            const pincodeEl = document.getElementById('pincode');
            if (pincodeEl) {
                delete pincodeEl.dataset.pendingPincode;
                delete pincodeEl.dataset.pendingPincodeCode;
            }
            getCities();
            getPincodes();
        });

        $(document).on('change', '#city', function () {
            applyMappedPincode();
        });
    });
</script>
