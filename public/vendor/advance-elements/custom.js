"use strict";
$(document).ready(function(){

    //select2 for state search
    $('.search-state').select2({
        ajax: {
            url: '/getStates',
            data: function (params) {
                var id = $(this).attr('data-desc');
                var country_id = $('#country-'+id).val();
                return {
                    search: params.term,
                    page: params.page || 1,
                    country_id: country_id
                };
            },
            dataType: 'json',
            processResults: function (data) {
                data.page = data.page || 1;
                return {
                    results: data.items.map(function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        };
                    }),
                    pagination: {
                        more: data.pagination
                    }
                }
            },
            cache: true,
            delay: 250
        },
        // placeholder: 'Select State',
    //                minimumInputLength: 2,
        multiple: false
    });

    //select2 for city search
    $('.select-city').select2({
        ajax: {
            url: '/getCity',
            data: function (params) {
                var id = $(this).attr('data-desc');
                var state_id = $('#state-'+id).val();
                return {
                    search: params.term,
                    page: params.page || 1,
                    state_id: state_id
                };
            },
            dataType: 'json',
            processResults: function (data) {
                data.page = data.page || 1;
                return {
                    results: data.items.map(function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        };
                    }),
                    pagination: {
                        more: data.pagination
                    }
                }
            },
            cache: true,
            delay: 250
        },
        placeholder: 'Select City',
    //                minimumInputLength: 2,
        multiple: false
    });

    //select2 for location search
    $('.select-location').select2({
        ajax: {
            url: '/getLocation',
            data: function (params) {
                var id = $(this).attr('data-desc');
                var city_id = $('#city-'+id).val();
                return {
                    search: params.term,
                    page: params.page || 1,
                    city_id: city_id
                };
            },
            dataType: 'json',
            processResults: function (data) {
                data.page = data.page || 1;
                return {
                    results: data.items.map(function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        };
                    }),
                    pagination: {
                        more: data.pagination
                    }
                }
            },
            cache: true,
            delay: 250
        },
        placeholder: 'Select location',
    //                minimumInputLength: 2,
        multiple: false
    });

    //same as permenent

    // on update page
    var perm_state_id = $('#perm_state_id');
    var perm_city_id = $('#perm_city_id');
    var location_id = $('#location_id');

    if (typeof perm_state_id != 'defined' || perm_state_id != null) {
        var $perm_state = $("<option selected></option>").val(perm_state_id.val()).text($('#perm_state_name').val());
        $('#state-perm').empty().append($perm_state).trigger('change');
    }


    if (typeof perm_city_id != 'defined' || perm_city_id != null ) {
        var $perm_city = $("<option selected></option>").val($('#perm_city_id').val()).text($('#perm_city_name').val());
        $('#city-perm').empty().append($perm_city).trigger('change');
    }

    if (typeof location_id!= 'defined' || location_id === null ) {
        var $perm_city = $("<option selected></option>").val($('#location_id').val()).text($('#location_name').val());
        $('#location').empty().append($perm_city).trigger('change');
    }

    if($('#same-address').is(":checked")) {
        isSameAddress();
    }
    $('#same-address').change(function() {
        if($(this).is(":checked")) {
            // alert('checked');
            isSameAddress();
        }else{
            notSameAddress();
        }

    });

    function isSameAddress(){
        $('#temp_addr1').val($('#permanent_addr1').val()).attr('readonly',true);
        $('#temp_addr2').val($('#permanent_addr2').val()).attr('readonly',true);
        $('#country-temp').val($('#country-perm').val()).attr('readonly',true);
        var $perm_state = $("<option selected></option>").val($('#state-perm').val()).text($('#select2-state-perm-container').text());
        $('#state-temp').empty().append($perm_state).trigger('change').attr('readonly',true);
        var $perm_city = $("<option selected></option>").val($('#city-perm').val()).text($('#select2-city-perm-container').text());
        $('#city-temp').empty().append($perm_city).trigger('change').attr('readonly',true);
        $('#temp_pincode').val($('#permanent_pincode').val()).attr('readonly',true);
    }

    function notSameAddress(){
        $('#temp_addr1').val('').removeAttr('readonly');
        $('#temp_addr2').val('').removeAttr('readonly');
        $('#country-temp').val('').removeAttr('readonly');
        $('#state-temp').val('').removeAttr('readonly');
        $('#city-temp').val('').removeAttr('readonly');
        $('#temp_pincode').val('').removeAttr('readonly');
    }

    // var d = new Date();
    // $(".datepicker").dateDropper({
    //     dropWidth:200,
    //     dropPrimaryColor:"#1abc9c",
    //     dropBorder:"1px solid #1abc9c",
    //     format: 'Y-m-d',
    //     maxYear:d.getFullYear() + 2
    // });

    $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true,
        });

    $(".timepicker").datetimepicker({
        format: "LT",
        icons: {
        up: "fa fa-chevron-up",
        down: "fa fa-chevron-down"
        }
    });

    $('.due_date').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true,
    });



    //form cloaning of work history
    $('#work-history-form').cloneya()
        .on('before_clone.cloneya', function (event, toclone) {
        // $(".datepicker").dateDropper();
        })
        .on('after_clone.cloneya', function (event, toclone, newclone) {
            // $(".datepicker").dateDropper();
        })
        .on('before_append.cloneya', function (event, toclone, newclone) {
            // $(".datepicker").dateDropper();
            $(newclone).css('display', 'none');
            $(toclone).fadeOut('fast', function () {
                $(this).fadeIn('fast');
            });
        })
        .on('after_append.cloneya', function (event, toclone, newclone) {
            $('.datepicker').datepicker({
		        format: 'yyyy-mm-dd',
		        autoclose: true,
		        todayHighlidht: true,
		    });


            $(newclone).slideToggle();
            console.log('finished cloning ' + toclone.attr('id') + ' to ' + newclone.attr('id'));
        })
        .off('remove.cloneya')
        .on('remove.cloneya', function (event, clone) {
            // clone.css('background-color', 'red');

            $(clone).slideToggle('slow', function () {
                $(clone).remove();
            });

        })
        .on('after_delete.cloneya', function () {
            console.log('deleted');
        });

        //education form
        $('#education-form').cloneya()
        .on('before_clone.cloneya', function (event, toclone) {
        // $(".datepicker").dateDropper();
        })
        .on('after_clone.cloneya', function (event, toclone, newclone) {
            // $(".datepicker").dateDropper();
        })
        .on('before_append.cloneya', function (event, toclone, newclone) {
            // $(".datepicker").dateDropper();
            $(newclone).css('display', 'none');
            $(toclone).fadeOut('fast', function () {
                $(this).fadeIn('fast');
            });
        })
        .on('after_append.cloneya', function (event, toclone, newclone) {
			$('.datepicker').datepicker({
			        format: 'yyyy-mm-dd',
			        autoclose: true,
			        todayHighlidht: true,
			    });


            $(newclone).slideToggle();
            console.log('finished cloning ' + toclone.attr('id') + ' to ' + newclone.attr('id'));
        })
        .off('remove.cloneya')
        .on('remove.cloneya', function (event, clone) {
            // clone.css('background-color', 'red');

            $(clone).slideToggle('slow', function () {
                $(clone).remove();
            });

        })
        .on('after_delete.cloneya', function () {
            console.log('deleted');
        });

        //dependant form
        $('#dependant-form').cloneya()
        .on('before_clone.cloneya', function (event, toclone) {
        // $(".datepicker").dateDropper();
        })
        .on('after_clone.cloneya', function (event, toclone, newclone) {
            // $(".datepicker").dateDropper();
        })
        .on('before_append.cloneya', function (event, toclone, newclone) {
            // $(".datepicker").dateDropper();
            $(newclone).css('display', 'none');
            $(toclone).fadeOut('fast', function () {
                $(this).fadeIn('fast');
            });
        })
        .on('after_append.cloneya', function (event, toclone, newclone) {
            $('.datepicker').datepicker({
		        format: 'yyyy-mm-dd',
		        autoclose: true,
		        todayHighlidht: true,
		    });


            $(newclone).slideToggle();
            console.log('finished cloning ' + toclone.attr('id') + ' to ' + newclone.attr('id'));
        })
        .off('remove.cloneya')
        .on('remove.cloneya', function (event, clone) {
            // clone.css('background-color', 'red');

            $(clone).slideToggle('slow', function () {
                $(clone).remove();
            });

        })
        .on('after_delete.cloneya', function () {
            console.log('deleted');
        });


        //emer-contact-form
        $('#emer-contact-form').cloneya();

        //billing details of quotaitions
        //emer-contact-form
        $('#billing-item').cloneya();

        //product details of COPF

        $('#product-item').cloneya();

        //select multiple roles
        $('#roles').select2({
            multiple:true,
            placeholder: 'Select Roles',
        });

        //manager Search
        $('#managers').select2({
            multiple:true,
            placeholder: 'Select Managers',
            ajax: {
                url: '/getManagers',
                data: function (params) {

                    return {
                        search: params.term,
                        page: params.page || 1,
                    };
                },
                dataType: 'json',
                processResults: function (data) {
                    data.page = data.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: data.pagination
                        }
                    }
                },
                cache: true,
                delay: 250,
            },
            templateResult: formatState,
            templateSelection: formatRepoSelection
        });

        function formatState (data) {
            // console.log("format");
            // console.log(data);
            if (data.loading) {
                return data.text;
            }

            var $container = $(
                `<div class="user-box">
                    <div class="media">
                        <div class="media-left" href="#!">
                            <img class="media-object img-radius" src="" alt="Generic placeholder image" data-toggle="tooltip" data-placement="top" title="user image">
                        </div>
                        <div class="media-body">
                            <div class="chat-header"></div>
                            <div class="social-designation"></div>
                        </div>
                    </div>
                </div>`
              );

            $container.find(".chat-header").text(data.first_name + " " + data.last_name);
            if (data.profile_image != null) {
                $container.find("img").prop('src',data.profile_image);
            }else{
                $container.find("img").prop('src','/images/avatar.jpg');
            }

            $container.find(".social-designation").text('Web Developer');
            return $container;
          }

          function formatRepoSelection (data) {
              console.log(data);
            return  data.text || data.first_name + " " + data.last_name;
          }
        //on update selected managers
        var emp_id = $('#emp_id').val();
        if (typeof emp_id != 'undefined' && emp_id != '') {
            $.ajax({
                url: '/getSelectedManagers',
                data:  {
                        emp_id: emp_id,
                },
                dataType: 'json',
                success: function (data) {
                    // console.log(data);
                    $.each(data,function(key,val){
                        // console.log(val.first_name);
                        // Create a DOM Option and pre-select by default~
                        var newOption = new Option(val.first_name + ' '+ val.last_name , val.id, true, true);
                        // Append it to the select
                        $('#managers').append(newOption).trigger('change');

                    });
                },

            });

        }

        //initialize customer search
        var is_checked = $("#existing").is(":checked");
        enableCustomer(is_checked);

        $(".cust").on("change",function(){
            let is_checked = $("#existing").is(":checked");
            enableCustomer(is_checked);
        });

         //initialize quotation select
         var is_checked = $("#quotation_type").is(":checked");
         enableQuotation(is_checked);

         $(".quotation").on("change",function(){
             let is_checked = $("#quotation_type").is(":checked");
             enableQuotation(is_checked);
         });

        $(".term").on("change",function(){
            var checkid = $(this).prop('id');

            $('#edit'+checkid).toggleClass('d-none');
            $('#submit'+checkid).addClass('d-none');
            $('#input'+checkid).addClass('d-none');
        });
        $('.edit').on('click',function(){
            let id = $(this).attr('data-id');
            // $(this).addClass('d-none');

            $('#submit'+id).removeClass('d-none');
            $('#input'+id).removeClass('d-none');
        });

        $('.submit').on('click',function(){
            let id = $(this).attr('data-id');
            let val =  $('#input'+id).val();
            $.ajax({
                url:'/updateTc',
                type:'GET',
                data:{
                    'id':id,
                    'val':val
                },
                success:function(result){
                    console.log(result.id);
                    $('#desc'+id).text(result.description);
                    $('#submit'+id).addClass('d-none');
                    $('#input'+id).addClass('d-none');
                }
            })
        });
        // search customer
        $('#search-customer').select2({
            ajax: {
                url: '/getCustomers',
                data: function (params) {
                    return {
                        search: params.term,
                        page: params.page || 1,
                    };
                },
                dataType: 'json',
                processResults: function (data) {

                    data.page = data.page || 1;
                    return {
                        results: data.items.map(function (item) {

                            return {
                                id: item.id,
                                text: item.company_name,
                                name:item.contact_PersonName,
                                mobile_no:item.mobile_no,
                                email_id:item.email_id,
                                address:item.address,
                            };

                        }),
                        pagination: {
                            more: data.pagination
                        }
                    }
                },
                cache: true,
                delay: 250
            },
            placeholder: 'Search...',
        //                minimumInputLength: 2,
            templateSelection: displayCustDetails,
            multiple: false
        });


        //send quotations
        var dataTosend = {};

        $('#compose').on('click',function(){
            $('#cc').val('').prop('disabled', false);
            $('#bcc').val('').prop('disabled', false);
            $('#subject').val('').prop('disabled', false);
            $('#msg').val('').prop('disabled', false);
            var id = $(this).attr('id');
            $('.submit-text').text('Send');
            $('.fa-spinner').addClass('d-none');
            $('#myModal').modal('show');
        });

        // $('.mail').on('click',function(event){
        //     event.preventDefault();
        //     $('#cc').val('').prop('disabled', false);
        //     $('#bcc').val('').prop('disabled', false);
        //     $('#subject').val('').prop('disabled', false);
        //     $('#msg').val('').prop('disabled', false);
        //     $('.submit-text').text('Send');
        //     $('.fa-spinner').addClass('d-none');
        //     var id = $(this).attr('id');
        //     var is_revised = $(this).attr('data-revised');
        //     // console.log(is_revised);
        //      $.ajax({
        //          type:"GET",
        //          url:'/getQuotationDetails',
        //          data:{'id':id,'is_revised':is_revised},
        //          success:function(result){
        //             //  console.log(result)
        //              $('#to_email').val(result.customer_email).attr('disabled',true);
        //              $('#quotation_no').val(result.quotation_no).attr('disabled',true);
        //              $('#revised_quotation_id').val(result.quotation_id);
        //              $('#main_quotation').val(result.quotation_id);
        //              $('#is_revised').val(result.is_revised)
        //              $('#myModal').modal('show');

        //          },
        //          error:function(err){console.log(err);}
        //      });
        //  });

         $('#search-customer-email').on('change',function(){
            var cust_id = $(this).val();
            if (cust_id != '') {
                $.ajax({
                    type:'GET',
                    url :'getQuotations',
                    data : { 'cust_id' : cust_id },
                    success:function(result){
                        var select = $('#main_quotation');
                        $('#quotation_type').prop('checked',true);
                        $('#revised_quotation_id').empty();
                        $('#is_revised').val(0);

                        enableQuotation(true);

                        if (result.length != 0) {

                            select.empty();
                            select.append('<option value="0">Select Quotation</option>');
                            $.each(result,function(key,val){
                                select.append('<option value="'+ val.id +'">'+val.quotation_no+'</option>')
                            })
                        }else{
                            select.empty();
                            select.append('<option value="0">No Quotation found</option>');
                        }

                    },
                    error: function(err){ console.log(err);
                    }
                });
            }


         });

         $('#main_quotation').on('change',function(){
            let main_id = $(this).val();
            if (main_id != '') {
                $.ajax({
                    url : '/getRevisedQuotations',
                    type : 'GET',
                    data : {'qtn_id':main_id},
                    success:function (result) {
                        var select = $('#revised_quotation_id');
                        if (result.length != 0) {
                            $('#revision').prop('disabled',false);
                            select.empty();
                            select.append('<option value="">Select Revision</option>');
                            $.each(result,function(key,val){
                                select.append('<option value="'+ val.id +'">'+val.quotation_no+'</option>')
                            })
                        }else{
                            $('#quotation_type').prop('checked',true);
                            $('#is_revised').val(0);

                            enableQuotation(true);
                            $('#main_qtn_err').text('No revsion found')
                            $('#revision').prop('disabled',true);
                            select.empty();
                            select.append('<option value="0">No Quotation found</option>');
                        }
                    },
                    error:function (err) {
                        console.log(err);
                    }
                });
            }
         });

         $('#submit').on('click',function(){
            dataTosend['to'] = $('#to_email').val();
			dataTosend['id'] = $('#main_quotation').val();
            dataTosend['subject'] = $('#subject').val();
            dataTosend['message'] = CKEDITOR.instances.msg.getData();
            dataTosend['cc'] = $('#cc').val();
            dataTosend['bcc'] = $('#bcc').val();
            dataTosend['is_revised'] = $('#is_revised').val();
            // console.log(dataTosend);
            if (dataTosend['is_revised'] == 1) {
                dataTosend['id'] = $('#revised_quotation_id').val();
            }
            var is_valid = validateForm();
            if (dataTosend['subject'] != '' && is_valid) {
                $('#subject-err').text('');
                $('.submit-text').text('Sending Email...');
                $('.fa-spinner').removeClass('d-none');
                $('#cc').prop('disabled', true);
                $('#bcc').prop('disabled', true);
                $('#subject').prop('disabled', true);
                $('#msg').prop('disabled', true);


                $.ajax({
                    type:"GET",
                    url:'/sendQuotation',
                    data:dataTosend,
                    success:function(result){
                        if (result.message == 'success') {
                            $('#myModal').modal('hide');
                            Swal.fire(
                                'Email Sent!',
                                'Quotation has been sent to customer email id!',
                                'success',
                                )
                                window.setTimeout(function(){
                                    location.reload();
                                } ,2000);
                                // location.reload();
                        }else if(result.err){
                            $('#myModal').modal('hide');
                            Swal.fire(
                                'Email Not Sent!',
                                'Please Configure Email!',
                                'warning'
                                )
                        }else{

                            $('#myModal').modal('hide');
                            Swal.fire(
                                'Email Not Sent!',
                                'Something went wrong!',
                                'error'
                                )
                        }
                    },
                    error:function(err){
                        console.log(err);
                        $('#myModal').modal('hide');
                        Swal.fire(
                            'Email Not Sent!',
                            'Something went wrong!',
                            'error'
                            )
                    }


               });
            } else {
                $('#subject-err').text('Please enter subject');
                return false;
            }


        });

        $("#cc").select2({
            tags: true,
            tokenSeparators: [',', ' '],
            createTag: function (params) {
                // Don't offset to create a tag if there is no @ symbol
                if (params.term.indexOf('@') === -1) {
                  // Return null to disable tag creation
                  return null;
                }

                return {
                  id: params.term,
                  text: params.term
                }
              },
              insertTag: function (data, tag) {
                // Insert the tag at the end of the results
                data.push(tag);
              },
              placeholder: 'Cc'
        })

        $("#bcc").select2({
            tags: true,
            tokenSeparators: [',', ' '],
            createTag: function (params) {
                // Don't offset to create a tag if there is no @ symbol
                if (params.term.indexOf('@') === -1) {
                  // Return null to disable tag creation
                  return null;
                }

                return {
                  id: params.term,
                  text: params.term
                }
              },
              insertTag: function (data, tag) {
                // Insert the tag at the end of the results
                data.push(tag);
              },
              placeholder: 'Bcc'
        })


//search user
        $('#search-user').select2({
            ajax: {
                url: '/getuser',
                data: function (params) {
                    return {
                        search: params.term,

                    };
                },
                dataType: 'json',
                processResults: function (data) {
                    console.log(data);
                    return {
                        results: data.items.map(function (item) {
                            return {

                                id: item.id,
                                first_name:item.first_name,
                                last_name:item.last_name,
                               };
                        }),

                    }
                },

                cache: true,
                delay: 250
            },
            placeholder: 'User Name',
               //minimumInputLength: 2,
            templateResult: formatUserName,
            templateSelection: displayUserName,
            multiple: false
        });
        function formatUserName(params) {
            console.log(params);
            var container = $(`<div>
                            <h6 class="first-name"></h6>
                            <h6 class="last-name"></h6>

                        </div>`);
            // console.log(container);
            container.find('.first-name').text(params.first_name);
            container.find('.last-name').text(params.last_name);


            return container;
        }
        function displayUserName(data) {

            return  data.text || data.first_name + " " + data.last_name;

        }
});
function openMailForm(e){
    $('#cc').val('').prop('disabled', false);
    $('#bcc').val('').prop('disabled', false);
    $('#subject').val('').prop('disabled', false);
    $('#msg').val('').prop('disabled', false);
    $('.submit-text').text('Send');
    $('.fa-spinner').addClass('d-none');

    var id = e.getAttribute('id');
    var is_revised = e.getAttribute('data-revised');

    $.ajax({
        type:"GET",
        url:'/getQuotationDetails',
        data:{'id':id,'is_revised':is_revised},
        success:function(result){
        //  console.log(result)
            $('#to_email').val(result.customer_email);
            $('#quotation_no').val(result.quotation_no).attr('disabled',true);
            $('#revised_quotation_id').val(result.quotation_id);
            $('#main_quotation').val(result.quotation_id);
            $('#is_revised').val(result.is_revised)
            $('#myModal').modal('show');

        },
        error:function(err){console.log(err);}
    });

}


function validateForm(){
    let customer = $('#search-customer-email').val();
    let quotation = $('#main_quotation').val();
    let to_mail = $('#to_email').val();
    var mailformat = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    console.log(quotation);

    if (customer == '') {
        $('#customer-err').text('Please select customer')
    } else {
        $('#customer-err').text('')
    }
    if (to_mail == '') {
        $('#mail-to-err').text('Please Enter email address')
    } else if(!mailformat.test(to_mail)){
        $('#mail-to-err').text('Please Enter valid email address')
    }else {
        $('#mail-to-err').text('')
    }
    if (quotation == 0) {
        $('#main_qtn_err').text('Please select Quotation')
        return false;
    }else{
        $('#main_qtn_err').text('')
    }

    if (quotation != 0 && customer == '') {
        return false;
    } else {
        return true;
    }

}
 //serach customer
 $('#search-customer-email').select2({
    ajax: {
        url: '/getEmailid',
        data: function (params) {
            return {
                search: params.term,
            };
        },
        dataType: 'json',
        processResults: function (data) {
            console.log(data);
            return {
                results: data.items.map(function (item) {
                    return {
                        id: item.id,
                        email_id:item.email_id,
                        name:item.contact_PersonName,
                        company_name:item.company_name,
                    };
                }),
            }
        },
        cache: true,
        delay: 250
    },
    placeholder: 'Search Customer...',
       //minimumInputLength: 2,
    templateResult: formatCustEmails,
    templateSelection: displayCustEmails,
    multiple: false
});

function formatCustEmails(params) {
    // console.log(params);
    var container = $(`<div>
                    <h6 class="comp-name"></h6>
                    <h6 class="comp-email"></h6>
                </div>`);
    // console.log(container);
    container.find('.comp-name').text(params.company_name);
    container.find('.comp-email').text(params.email_id);

    return container;
}
function displayCustEmails(data) {

    return  data.text || data.email_id;

}

// header('Set-Cookie: cross-site-cookie=name; SameSite=None; Secure');
function getId(obj){
    // console.log(obj);
    var cpu, qty, disc = 0;
    var id = obj.id;
    var checkId = id.match(/\d+/g);

    if (checkId != null) {
        cpu = $('#cost_per_unit'+checkId).val();
        qty = $('#quantity'+checkId).val();
        disc = $('#discount' + checkId).val() || 0;

    }else{
        cpu = $('#cost_per_unit').val();
        qty = $('#quantity').val();
        disc = $('#discount').val() || 0;
    }
    calculateTotal(cpu, qty, disc, checkId);
    // console.log(thenum);
    // console.log(cpu);
    // console.log(qty);
    // calculateTotal()



}
function calculateTotal(cpu,qty, disc, checkId){

    var totalCost = cpu*qty;
    var amount = totalCost - disc;

    if (checkId != null) {
        $('#total_cost'+checkId).val(amount);
    } else {
        $('#total_cost').val(amount);
    }
    // console.log("total = "+totalCost);

}
//    customer search enable

function enableCustomer(is_checked){
    if (is_checked) {
        $('#search-cust').removeClass('d-none');
        $('#new-cust').addClass('d-none');
                $('#address-block').addClass('d-none');
$('#create-oppt').attr('disabled',true)

    } else {
        $('#search-cust').addClass('d-none');
                $('#address-block').removeClass('d-none');
$('#new-cust').removeClass('d-none');
        $('#create-oppt').attr('disabled',false)
    }
}

function enableQuotation(is_checked){
    if (is_checked) {
        $('.revision').addClass('d-none');
        $('#is_revised').val(0);
    } else {

        let is_available = $('#main_quotation').val();


        if (is_available != 0) {
            $('#is_revised').val(1);
            $('.revision').removeClass('d-none');
            $('#main_qtn_err').text('');
        }else{
            // validateForm();
            $('#quotation_type').prop('checked',true);
            $('#is_revised').val(0);
            enableQuotation(true);
            // $('#main_qtn_err').text('please Select quotation');

        }

    }
}
function displayCustDetails(data){
   return  data.text || data.first_name + " " + data.last_name;
}

//profile image upload
function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#imagePreview').css('background-image', 'url('+e.target.result +')');
            $('#imagePreview').hide();
            $('#imagePreview').fadeIn(650);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
$("#imageUpload").change(function() {
    readURL(this);
    // console.log(this);
    $('#uploadImage').submit();
});

//edit-account info on my profile

$('#edit-account-info').on('click',function(){
    $('#password-label').addClass('d-none');
    $('#password_input').removeClass('d-none');
    $('#newpass_input').removeClass('d-none');
    $('#confirmpass_input').removeClass('d-none');
    $('#newpass-label').removeClass('d-none');
    $('#confirmpass-label').removeClass('d-none');


    $(this).hide();
    $('#submit-password').removeClass('d-none');

});

$('#submit-password').on('click',function(){

    let id = $(this).attr('data-id');
    console.log(id);
    var old_password =  $('#password_input').val();
    var newpass =  $('#newpass_input').val();
    var confirmpass = $('#confirmpass_input').val();

    if(newpass == confirmpass)
    {

    $.ajax({
        url:'/editpassword',
        type:'GET',
        data:{
            'password':old_password,
            'newpass':newpass,
            'confirmpass':confirmpass,
        },
        success:function(result){
            console.log(result);
            if(result.same)
            {
                // alert('The password you have entered is same as old !');
                Swal.fire(
                    'Incorrect Password!',
                    'The password you have entered is same as old !',
                    'warning'
                    )

            }
            else if(result.null)
            {
                // alert("Please Enter Password");
                Swal.fire(
                    'Incorrect Password!',
                    'Please Enter Password!',
                    'warning'
                    )
            }
            else if(result.success)
            {
                // alert('Password has been changed !');

                Swal.fire(
                    'Password Changed!',
                    'Password has been changed !',
                    'success'
                    )
                $('#password-label').removeClass('d-none');
                $('#password_input').addClass('d-none');
                $('#newpass_input').addClass('d-none');
                $('#confirmpass_input').addClass('d-none');
                $('#newpass-label').addClass('d-none');
                $('#confirmpass-label').addClass('d-none');

                $('#submit-password').addClass('d-none');
                $('#edit-account-info').show();



            }
            else
            {
                // alert('The password you have entered is incorrect !');
                Swal.fire(
                    'Incorrect Password!',
                    'The password you have entered is incorrect !',
                    'error'
                    )
            }

        },
        error:function(err){
            console.log(err);

        }
    })
}
else
{
    alert('New password and Confirm password must be same');
}


});

//// search customer
$('#search-account').select2({
    ajax: {
        url: '/getAccounts',
        data: function (params) {
            return {
                search: params.term,
                page: params.page || 1,
            };
        },
        dataType: 'json',
        processResults: function (data) {

            data.page = data.page || 1;
            return {
                results: data.items.map(function (item) {

                    return {
                        id: item.id,
                        text: item.name,
                    };

                }),
                pagination: {
                    more: data.pagination
                }
            }
        },
        cache: true,
        delay: 250
    },
    placeholder: 'Search Account...',
//                minimumInputLength: 2,
    templateSelection: displayAccountDetails,
    multiple: false
});
$('.select-account').select2({
    ajax: {
        url: '/getAccounts',
        data: function (params) {
            return {
                search: params.term,
                page: params.page || 1,
            };
        },
        dataType: 'json',
        processResults: function (data) {

            data.page = data.page || 1;
            return {
                results: data.items.map(function (item) {

                    return {
                        id: item.id,
                        text: item.name,
                    };

                }),
                pagination: {
                    more: data.pagination
                }
            }
        },
        cache: true,
        delay: 250
    },
    placeholder: 'Search Account...',
    //                minimumInputLength: 2,
    templateSelection: displayAccountDetails,
    multiple: false
});
function displayAccountDetails(data){
    return  data.text || data.name;
 }

 
 //search contacts
 //// search customer
$('#search-contacts').select2({
    ajax: {
        url: '/getContacts',
        data: function (params) {
            return {
                search: params.term,
                page: params.page || 1,
            };
        },
        dataType: 'json',
        processResults: function (data) {

            data.page = data.page || 1;
            return {
                results: data.items.map(function (item) {
                    console.log(item);
                    return {
                        id: item.id,
                        text: item.salutation + " " + item.first_name + " " + item.last_name,
                    };

                }),
                pagination: {
                    more: data.pagination
                }
            }
        },
        cache: true,
        delay: 250
    },
    placeholder: 'Search Contacts...',
//                minimumInputLength: 2,
    templateSelection: displayContactDetails,
    multiple: false
});
function displayContactDetails(data){
    return  data.text || data.salutation + " " + data.first_name + " " + data.last_name;
 }
 //on update selected contact
var seletedContactId = $('#selected-contact-id');
    console.log(seletedContactId);
    if (typeof seletedContactId != 'defined' || seletedContactId != null) {
        var option = $("<option selected></option>").val(seletedContactId.val()).text(seletedContactId.attr('data-contact-name'));
        $('#search-contacts').empty().append(option).trigger('change');
    }
//search oppts
$('#search-oppts').select2({
    ajax: {
        url: '/getOppts',
        data: function (params) {
            return {
                search: params.term,
                page: params.page || 1,
            };
        },
        dataType: 'json',
        processResults: function (data) {

            data.page = data.page || 1;
            return {
                results: data.items.map(function (item) {
                    console.log(item);
                    return {
                        id: item.id,
                        text: item.name,
                    };

                }),
                pagination: {
                    more: data.pagination
                }
            }
        },
        cache: true,
        delay: 250
    },
    placeholder: 'Search Opportunities...',
//                minimumInputLength: 2,
    templateSelection: displayOpptDetails,
    multiple: false
});
function displayOpptDetails(data){
    return  data.text || data.name;
 }
 $(function(){
     //on update
    var seleted_account = $('#account');
    // console.log(seleted_account);
    if (typeof seleted_account != 'defined' || seleted_account != null) {
        var option = $("<option selected></option>").val(seleted_account.val()).text(seleted_account.attr('data-account-name'));
        $('#search-account').empty().append(option).trigger('change');
    }

    //lead status change
    var lead_id = $('#lead-id').val();
    $('.lead-status').on('click',function(){
        var curr_status = $(this).attr('data-status');
        // alert(lead_id);
        if (curr_status == 'Converted') {
            $('#lead-convert').modal('show');
        }else{
            $.ajax({
                url:'/lead-status-change',
                data:{'id':lead_id,'status':curr_status},
                type:'GET',
                success:function(result){
                    console.log(result.success);
                    if (result.success == 'success') {
                        location.reload();
                    }
                },
                error:function(err){
                    console.log(err);

                }
            })
        }
    })

    //submit convert form
    $('#lead-convert-submit').on('click',function(){
        var acc_name = $('#acc_name').val();
        var contact_sal = $('#contact_sal').val();
        var contact_fname = $('#contact_fname').val();
        var contact_mname = $('#contact_mname').val();
        var contact_lname = $('#contact_lname').val();
        var contact_suffix = $('#contact_suffix').val();
        var oppt_name = $('#oppt_name').val();
        $.ajax({
            url:'/lead-convert',
            data:{'id':lead_id,'acc_name':acc_name,'c_sal':contact_sal,'c_fname':contact_fname,'c_mname':contact_mname,'c_lname':contact_lname,'c_suffix':contact_suffix,'oppt_name':oppt_name},
            type:'GET',
            success:function(result){
                console.log(result.success);
                if (result.success == 'success') {
                    $('#lead-convert').modal('hide');
                    $('#lead-converted').modal('show');
                }
            },
            error:function(err){
                console.log(err);

            }
        })



    })

    //change opportunity status
    var oppt_id = $('#oppt-id').val();
    $('.oppt-status').on('click',function(){
        var curr_status = $(this).attr('data-status');
        // alert(lead_id);
            $.ajax({
                url:'/oppt-status-change',
                data:{'id':oppt_id,'status':curr_status},
                type:'GET',
                success:function(result){
                    console.log(result.success);
                    if (result.success == 'success') {
                        location.reload();
                    }
                },
                error:function(err){
                    console.log(err);

                }
            })
    })
    
 //change Quotation status
    var quotationId = $('#quotation-id').val();
    $('.quotation-status').on('click',function(){
        var currStatus = $(this).attr('data-status');
        var isRevised = $(this).attr('data-revised');
        // alert(lead_id);
            $.ajax({
                url:'/quotation-status-change',
                data:{'id':quotationId,'status':currStatus, 'isRevised':isRevised},
                type:'GET',
                success:function(result){
                    console.log(result.success);
                    if (result.success == 'success') {
                        location.reload();
                    }
                },
                error:function(err){
                    console.log(err);

                }
            })
    })

    //reminder meeting

    $(document).ready(function(){
        $("#meeting_reminder").click(function(){
            if ($(this).is(":checked")) {
                $(".meeting_date").show();
            } else {
                $(".meeting_date").hide();
            } 

            if ($(this).is(":checked")) {
                $(".meeting_time").show();
            } else {
                $(".meeting_time").hide();
            }
        });
    });

    //reminder task

    $(document).ready(function(){
        $("#task_reminder").click(function(){
            if ($(this).is(":checked")) {
                $(".task_date").show();
            } else {
                $(".task_date").hide();
            }

            if ($(this).is(":checked")) {
                $(".task_time").show();
            } else {
                $(".task_time").hide();
            }
        });
    });

    //default date and time

    $("#start_date").change(function (){
        var val=$("#start_date").val();
        $("#end_date").val(val);
    });

    $("#start_time").click(function (){
        //alert();
        var val1=$("#start_time").val();
        $("#end_time").val(val1);
    });


    //submit call
    $('#submit-call').on('click',function(){
        var call_subject = $('#call_subject').val();
        var call_status = $('#call_status').val();
        var call_contact_id = $('#call_contact_id').val();
        var call_type = $('#call_type').val();
        var call_duration = $('#call_duration').val();
        var call_description = $('#call_description').val();
        var call_to_lead = $('#call_contact_id').attr('data-info')
        $.ajax({
            url:'/submit-call',
            data:{
                'call_subject':call_subject,
                'call_status':call_status,
                'call_contact_id':call_contact_id,
                'call_type':call_type,
                'call_duration':call_duration,
                'call_description':call_description,
                'call_to_lead':call_to_lead,
            },
            type:'GET',
            success:function(result){
                console.log(result);

                if (result.success == 'success') {
                    location.reload();
                }else{
                    // console.log(result.call_subject[0]);
                    if (result.call_subject) {

                        $('#subject-err').text(result.call_subject[0]);
                    } else {
                        $('#subject-err').text('');

                    }
                    if (result.call_status) {

                        $('#status-err').text(result.call_status[0]);
                    } else {
                        $('#status-err').text('');

                    }
                }

            },
            error:function(err){
                console.log(err);

            }
        })
    });


    //submit task

    $('#submit-task').on('click',function(){
        var task_subject = $('#task_subject').val();
        var task_status = $('#task_status').val();
        var task_contact_id = $('#task_contact_id').val();
        var priority = $('#priority').val();
        var dua_date = $('#dua_date').val();
        var task_description = $('#task_description').val();
        var reminder = $('#reminder').val();
        var rem_date = $('#rem_date').val();
        var rem_time = $('#rem_time').val();
        var task_to_lead = $('#task_contact_id').attr('data-info')


        $.ajax({
            url:'/submit-task',
            data:{
                'task_subject':task_subject,
                'task_status':task_status,
                'task_contact_id':task_contact_id,
                'priority':priority,
                'dua_date':dua_date,
                'task_description':task_description,
                'reminder':reminder,
                'rem_date':rem_date,
                'rem_time':rem_time,
                'task_to_lead':task_to_lead
            },
            type:'GET',
            success:function(result){
                console.log(result);

                if (result.success == 'success') {
                    location.reload();
                }else{
                    // console.log(result.task_subject[0]);
                    if (result.task_subject) {

                        $('#task-subject-err').text(result.task_subject[0]);
                    } else {
                        $('#task-subject-err').text('');

                    }
                    if (result.task_status) {

                        $('#task-status-err').text(result.task_status[0]);
                    } else {
                        $('#task-status-err').text('');

                    }
                }

            },
            error:function(err){
                console.log(err);

            }
        })
    });



    //submit Meeting

    $('#submit-meeting').on('click',function(){
        var meeting_subject = $('#meeting_subject').val();
        var meeting_status = $('#meeting_status').val();
        var meeting_contact_id = $('#meeting_contact_id').val();
        var account = $('#search-account').val();
        var meeting_location = $('#meeting_location').val();
        var start_date = $('#start_date').val();
        var start_time = $('#start_time').val();
        var end_date = $('#end_date').val();
        var end_time = $('#end_time').val();
        var meeting_description = $('#meeting_description').val();
        var meeting_reminder = $('#meeting_reminder').val();
        var meeting_rem_date = $('#meeting_rem_date').val();
        var meeting_rem_time = $('#meeting_rem_time').val();
        var meeting_to_lead = $('#meeting_contact_id').attr('data-info')

        $.ajax({
            url:'/submit-meeting',
            data:{
                'meeting_subject':meeting_subject,
                'meeting_status':meeting_status,
                'meeting_contact_id':meeting_contact_id,
                'account':account,
                'meeting_location':meeting_location,
                'start_date':start_date,
                'start_time':start_time,
                'end_date':end_date,
                'end_time':end_time,
                'meeting_description':meeting_description,
                'meeting_reminder':meeting_reminder,
                'meeting_rem_date':meeting_rem_date,
                'meeting_rem_time':meeting_rem_time,
                'meeting_to_lead':meeting_to_lead
            },
            type:'GET',
            success:function(result){
                console.log(result);

                if (result.success == 'success') {
                    location.reload();
                }else{
                    // console.log(result.meeting_subject[0]);
                    if (result.meeting_subject) {

                        $('#meeting-subject-err').text(result.meeting_subject[0]);
                    } else {
                        $('#meeting-subject-err').text('');

                    }
                    if (result.meeting_status) {

                        $('#meeting-status-err').text(result.meeting_status[0]);
                    } else {
                        $('#meeting-status-err').text('');

                    }
                }

            },
            error:function(err){
                console.log(err);

            }
        })
    });
 })
//to enable disable form inputs

$(function () {
    var formBlocks = {
        oppt: $('#create-oppt').is(':checked'),
        followup: $('#is_followup').is(':checked'),
        meeting: $('#is_meeting').is(':checked'),
        task: $('#is_task').is(':checked'),
    };
    // console.log(formBlocks);
    enableForm(formBlocks);

    $('#create-oppt').on('change', function () {
        formBlocks.oppt = $(this).is(':checked')
        enableForm(formBlocks);
    })
    $('#is_followup').on('change', function () {
        formBlocks.followup = $(this).is(':checked')
        enableForm(formBlocks);
    })
    $('#is_meeting').on('change', function () {
        formBlocks.meeting = $(this).is(':checked')
        enableForm(formBlocks);
    })
    $('#is_task').on('change', function () {
        formBlocks.task = $(this).is(':checked')
        enableForm(formBlocks);
    })
})
function enableForm(formBlocks) {
    $.each(formBlocks, function (key, val) {
        // console.log(val);
        if (!val) {
            $('#' + key + '-inputs').addClass('d-none');
        } else {
            $('#' + key + '-inputs').removeClass('d-none');
        }
    })
}


function openAccountForm() {
    $('#search-account').select2('close');
    $('#add-account-form').modal('show');
}

function openOpptForm() {
    $('#search-oppts').select2('close');
    $('#add-oppt-form').modal('show');
}
function openContactForm() {
    $('#search-contacts').select2('close');
    $('#add-contact-form').modal('show');
}
$(function () {

    $('#account-form').on('submit', function (event) {
        event.preventDefault();
        var data = new FormData(this);
        var token = $('input[name="_token"]').attr('value');
        $.ajax({
            headers: {
                'X-CSRF-Token': token
            },
            type: "POST",
            url: "/add-account",
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 800000,
            success: function (data) {
                console.log('success', data);
                $('#add-account-form').modal('hide');
                Swal.fire(
                    'Success!',
                    'New account added successfully',
                    'success',
                )
            },
            error: function (e) {
                var errors = e.responseJSON;
                if (errors.name) {
                    $('#name-err').html(errors.name[0]);
                } else {
                    $('#name-err').html('');
                }
                if (errors.email) {
                    $('#email-err').html(errors.email[0]);
                } else {
                    $('#email-err').html('');
                }
                if (errors.phone) {
                    $('#phone-err').html(errors.phone[0]);
                } else {
                    $('#phone-err').html('');
                }
                if (errors.ship_zip) {
                    $('#ship-zip-err').html(errors.ship_zip[0]);
                } else {
                    $('#ship-zip-err').html('');
                }
                if (errors.bill_zip) {
                    $('#bill-zip-err').html(errors.bill_zip[0]);
                } else {
                    $('#bill-zip-err').html('');
                }
            }
        });
    });

    $('#submit-oppt').on('click', function () {
        var token = $('input[name="_token"]').attr('value');
        var oppt_name = $('#oppt_name').val();
        var account_id = $('#select-account').val();
        var stage = $('#stage').val();
        var amount = $('#amount').val();
        var probability = $('#probability').val();
        var type = $('#type').val();
        var closed_date = $('#closed_date').val();

        $.ajax({
            headers: {
                'X-CSRF-Token': token
            },
            type: "POST",
            url: "/add-oppt",
            data: { 'oppt_name': oppt_name, 'account_id': account_id, 'stage': stage, 'amount': amount, 'probability': probability, 'type': type, 'closed_date': closed_date },
            success: function (data) {
                console.log('success', data);
                $('#add-oppt-form').modal('hide');
                Swal.fire(
                    'Success!',
                    'New account added successfully',
                    'success',
                )
            },
            error: function (e) {
                var errors = e.responseJSON;
                console.log(errors);
                if (errors.oppt_name) {
                    $('#oppt-name-err').html(errors.oppt_name[0]);
                } else {
                    $('#oppt-name-err').html('');
                }
                if (errors.account_id) {
                    $('#acc-err').html(errors.account_id[0]);
                } else {
                    $('#acc-err').html('');
                }
                if (errors.amount) {
                    $('#amount-err').html(errors.amount[0]);
                } else {
                    $('#amount-err').html('');
                }
                if (errors.probability) {
                    $('#prob-err').html(errors.probability[0]);
                } else {
                    $('#prob-err').html('');
                }

            }
        });
    })

    $('#submit-contact').on('click', function () {
        var token = $('input[name="_token"]').attr('value');
        var data = {
            'salutation': $('#salutation').val(),
            'first_name': $('#first_name').val(),
            'middle_name': $('#middle_name').val(),
            'last_name': $('#last_name').val(),
            'title': $('#title').val(),
            'department': $('#department').val(),
            'email': $('#email').val(),
            'mobile': $('#mobile').val(),
            'description': $('#description').val(),
            'contact_account': $('#contact-account').val(),
        };

        console.log(data);
        $.ajax({
            headers: {
                'X-CSRF-Token': token
            },
            type: "POST",
            url: "/add-contact",
            data: data,
            success: function (result) {
                console.log('success', result);
                $('#add-contact-form').modal('hide');
                Swal.fire(
                    'Success!',
                    'New account added successfully',
                    'success',
                )
            },
            error: function (e) {
                var errors = e.responseJSON;
                console.log(errors);
                if (errors.first_name) {
                    $('#first-name-err').html(errors.first_name[0]);
                } else {
                    $('#first-name-err').html('');
                }
                if (errors.contact_account) {
                    $('#account-err').html(errors.contact_account[0]);
                } else {
                    $('#account-err').html('');
                }
                if (errors.email) {
                    $('#contact-email-err').html(errors.email[0]);
                } else {
                    $('#contact-email-err').html('');
                }
                if (errors.mobile) {
                    $('#mobile-err').html(errors.mobile[0]);
                } else {
                    $('#mobile-err').html('');
                }

            }
        });
    })
})