<?php echo view('commFile/header'); ?>
<?php echo view('commFile/navbar'); ?>
<div id="main">
    <div class="row">
        <div class="col s12">
            <div class="container">
                <div class="section">
                    <div class="row">
                        <div class="col s12">
                            <div class="card">
                                <div class="row">
                                    <div class="col s12">
                                        <ul class="tabs">
                                            <li class="tab col m3"><a class="active" href="#profile">Keyword</a></li>
                                            <li class="tab col m3"><a href="#session">Category</a></li>
                                        </ul>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            <div id="profile" class="col s12">
                                                <div class="card-header mb-3">
                                                    <h5 class="card-title mb-0">Keyword Details
                                                    </h5>
                                                </div>
                                                <div class="col l8 s12">
                                                    <div class="mb-3  table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr. No.</th>
                                                                    <th>Keyword</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="keywordTableView">

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="card col l4 s12" id="myModal">
                                                    <h5 class="card-title">Add Keyword</h5>
                                                    <form id="cardFrom">
                                                        <div class="row">
                                                            <div class="input-field col l8">
                                                                <input class="comInput" type="text" name="keyword_name" id="keywordInp" required>
                                                                <label class=" labedActive active" for="keywordInp">Keyword </label>
                                                            </div>
                                                            <div class="mt-7 col l4" id="btnPostion">
                                                                <input type="submit" data-id="no" class="btn btn-small addCompBtnSub " value="Add" id="addKeyword">
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="session" class="col s12">
                                            <div class="row">
                                                <div class="card-header mb-3">
                                                    <h5 class="card-title mb-0">Category details
                                                    </h5>
                                                </div>

                                                <div class="col l8 s12">
                                                    <div class="mb-3  table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr. No.</th>
                                                                    <th>Category</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="categoryTableView">

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="card col l4 s12" id="myModal2">
                                                    <form id="cardFrom2">
                                                        <h5 class="card-title">Add category</h5>
                                                        <div class="row">
                                                            <div class="input-field col l8">
                                                                <input class="comInput" type="text" name="category_name" id="categoryInp" required>
                                                                <label class=" labedActive active" for="categoryInp">Category </label>
                                                            </div>
                                                            <div id="btnPostion2" class="mt-7 col l4">
                                                                <input type="submit" data-id="no" class="btn btn-small" value="Add" id="addCategory">
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- end main content-->
<?php echo view('commFile/footBar.php'); ?>
<?php echo view('commFile/footer.php'); ?>
<script src="assets/dropify/dropify.js"></script>
<script>
    $(document).ready(function() {

        getData();
        var keywordJsonData, categoryList;

        function getData() {
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                type: 'POST',
                url: 'getListKeywordAndCategoryAjax',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {

                    loadKeywordList(data.keywordList)
                    loadCategoryList(data.categoryList)
                },
                error: function(xhr) {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                }
            });
        }



        // $(document).on('keyup change', '#keywordInp', checkForKeywordExist)

        function checkForKeywordExist() {
            let keyword = $('#keywordInp').val();
            let data = findKeywordInArray(keywordJsonData, keyword)
            console.log(data);

            if (data.length !== 0) {
                alert('Keyword Already Exist');
                return false;
            }
            return 1;
        }

        function findKeywordInArray(array, keyword) {
            // Use jQuery's grep function to filter the array
            return $.grep(array, function(item) {
                // Check if any property of the object contains the keyword
                return Object.values(item).some(function(value) {

                    return typeof value === 'string' && value.toLocaleLowerCase().trim().includes(keyword.toLocaleLowerCase().trim());
                });
            });
        }
        //******************************************* Keyword **************************************


        function refreshForm() {
            $('.comInput').val('');
            $('.labedActive').removeClass('active');
        }

        function loadKeywordList(data) {
            keywordJsonData = data
            $('#keywordTableView').html('');
            var output = '';
            var cnt = 1;
            $.each(data, function(index, val) {
                let editBtn = '<button type="button" class="btn-small btn-floating waves-effect waves-light orange  darken-1 updateKeyword" data-id="' + val.keyword_id + '"><i class="material-icons">edit_square</i></button > ';
                let enBtn = '<button  type="button" class="btn-small btn-floating waves-effect waves-light blue  darken-1 disable" data-id="' + val.keyword_id + '" data-user="' + val.keyword_name + '" value="Dis"><i class="material-icons">check_circle</i></button>';
                let dsBtn = '<button type="button" class="btn-small btn-floating waves-effect waves-light red  darken-1 delKeyword" data-id="' + val.keyword_id + '" data-user="' + val.keyword_name + '" value="Ena" style="color:red;"><i class="material-icons red">cancel</i></button>';
                let actBtn = dsBtn;
                output += `<tr>
                        <td>${cnt}</td>
                        <td>${val.keyword_name}</td>
                        <td>${editBtn} ${actBtn} </td>
                    </tr>`;
                cnt++;
            })
            if (cnt == 1) {
                output += `<tr><td colspan="7">No Data</td> </tr>`;
            }
            $('#keywordTableView').append(output);
        }

        $("form#cardFrom").submit(function(e) {
            e.preventDefault();
            checkForKeywordExist()

            var csrfToken = $('#csrf_token').val();
            var loggedUserId = $('#user_id').val();
            var opt = $('#addKeyword').attr('data-id');
            if (opt == 'no') {
                var formData = $(this).serialize();
                // formData = formData + '&loggedUserId=' + loggedUserId;
                if (checkForKeywordExist()) {
                    $.ajax({
                        url: '/addKeywordAjax',

                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        method: 'post',
                        dataType: 'json',
                        success: function(data) {
                            loadKeywordList(data)
                            toastr.success("Keyword Added");

                        },
                        error: function() {
                            toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                        }
                    })
                }
            } else {
                var fyId = $('#updateKeyword').attr('data-fyid');
                var formData = $(this).serialize() + "&keyword_id=" + fyId;
                $.ajax({
                    url: '/updateKeywordAjax',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    method: 'post',
                    dataType: 'json',
                    success: function(data) {
                        loadKeywordList(data)
                        toastr.success("Keyword updated");
                    },
                    error: function() {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                    }
                })
            }
            refreshForm()

        });

        $(document).on('click', '.updateKeyword', function() {
            $('#btnPostion').html('');
            var keywordId = $(this).attr('data-id');
            const foundData = keywordJsonData.find(fy => fy.keyword_id == keywordId);
            var updateBtn = '<input id="updateKeyword" data-id="update" data-fyid="' + foundData.keyword_id + '"  type="submit" class="btn btn-primary btn-small" value="Update" >';
            $('#keywordInp').val(foundData.keyword_name);
            $('.labedActive').addClass('active');
            $('#btnPostion').html(updateBtn);
        })


        $(document).on('click', '.delKeyword', function() {
            let userId = $(this).attr('data-id');
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/deleteKeywordAjax",
                method: "POST",
                data: {
                    userId: userId
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    loadKeywordList(data)
                    toastr.success("Keyword Deleted");
                },
                error: function() {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                }
            });
        });
        //******************************************* */ category **************************************
        var categoryJsonData;

        function checkForCategoryExist() {
            let category = $('#categoryInp').val();
            let data = findKeywordInArray(categoryJsonData, category)

            if (data.length !== 0) {
                alert('category Already Exist');
                return false;
            }
            return 1;
        }

        function loadCategoryList(data) {
            categoryJsonData = data;
            $('#categoryTableView').html('');
            var output = '';
            var cnt = 1;
            $.each(data, function(index, val) {
                let editBtn = '<button type="button" class="btn-small btn-floating waves-effect waves-light orange  darken-1 updateCategory" data-id="' + val.category_id + '"><i class="material-icons">edit_square</i></button > ';
                let enBtn = '<button  type="button" class="btn-small btn-floating waves-effect waves-light blue  darken-1 disable" data-id="' + val.category_id + '" data-user="' + val.category_name + '" value="Dis"><i class="material-icons">check_circle</i></button>';
                let dsBtn = '<button type="button" class="btn-small btn-floating waves-effect waves-light red  darken-1 delCategory" data-id="' + val.category_id + '" data-user="' + val.category_name + '" value="Ena" style="color:red;"><i class="material-icons red">cancel</i></button>';
                let actBtn = dsBtn;
                output += `<tr>
                                <td>${cnt}</td>
                                <td>${val.category_name}</td>
                                <td>${editBtn} ${actBtn} </td>
                            </tr>`;
                cnt++;
            })
            if (cnt == 1) {
                output += `<tr><td colspan="7">No Data</td> </tr>`;
            }
            $('#categoryTableView').append(output);
        }

        $("form#cardFrom2").submit(function(e) {
            e.preventDefault();
            var csrfToken = $('#csrf_token').val();
            var loggedUserId = $('#user_id').val();
            var opt = $('#addCategory').attr('data-id');
            if (opt == 'no') {
                var formData = $(this).serialize();
                // formData = formData + '&loggedUserId=' + loggedUserId;
                if (checkForCategoryExist()) {
                    $.ajax({
                        url: '/addCategoryAjax',

                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        method: 'post',
                        dataType: 'json',
                        success: function(data) {
                            loadCategoryList(data)
                            toastr.success("Category Added");

                        },
                        error: function() {
                            toastr.error("Something is wrong, Error Code: " + xhr.status + " ");
                        }
                    })
                }
            } else {
                var fyId = $('#updateCategory').attr('data-categoryid');
                var formData = $(this).serialize() + "&category_id=" + fyId;
                $.ajax({
                    url: '/updateCategoryAjax',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    method: 'post',
                    dataType: 'json',
                    success: function(data) {
                        loadCategoryList(data)
                        toastr.success("Category Update");
                    },
                    error: function() {
                        toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                    }
                })
            }
            refreshForm()

        });

        $(document).on('click', '.updateCategory', function() {
            //  `thl_category_id`, `thl_category`, `thl_category_remark` FROM `tbl_category_ledger`
            console.log(categoryJsonData);
            var categoryId = $(this).attr('data-id');
            const foundData = categoryJsonData.find(fy => fy.category_id == categoryId);
            var updateBtn = '<input id="updateCategory" data-id="update" data-categoryid="' + foundData.category_id + '"  type="submit" class="btn btn-primary btn-small" value="Update" >';
            $('#categoryInp').val(foundData.category_name);
            $('.labedActive').addClass('active');
            $('#btnPostion2').html(updateBtn);
        })


        $(document).on('click', '.delCategory', function() {
            let userId = $(this).attr('data-id');
            var csrfToken = $('#csrf_token').val();
            $.ajax({
                url: "/deleteCategoryAjax",
                method: "POST",
                data: {
                    userId: userId
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                success: function(data) {
                    toastr.success("Category Deleted");
                    loadCategoryList(data)
                },
                error: function() {
                    toastr.error("Something is wrong, Error Code: " + xhr.status + " ");

                }
            });
        });

    });
</script>