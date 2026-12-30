		</div>
	</div>
<div class="col-md-3">
</div>
<div class="col-md-6">

<div class='alert alert-success text-center small'>تهیه و تنظیم: <a class="alert-link" href="http://farabegir.com" target="_blank">دکتر محسن سجودی</a></div></div>
<div class="col-md-3">
</div>
</div>
</div>
    <!-- /container -->
 
<!-- jQuery library -->
<script src="../libs/js/jquery-3.2.1.min.js" ></script>

 
<!-- Bootstrap JavaScript -->
<script src="../libs/js/bootstrap.min.js" ></script>

<!-- Datatable Javascript -->
<script src="../libs/js/jquery.dataTables.min.js" ></script>
<script src="../libs/js/dataTables.bootstrap.min.js" ></script>


<!-- load Datatable -->
<script>

$(document).ready(function() {
		$('#courses').DataTable({
			"language": {
				"sSearch": "جستجو:",
				"sLengthMenu": "نمایش _MENU_ رکورد",
				"zeroRecords": "متاسفانه رکوردی یافت نشد.",
				"info": "نمایش _PAGE_ از _PAGES_",
				"infoEmpty": "رکوردی موجود نیست",
				"infoFiltered": "(فیلتر شده از _MAX_ رکورد)",
							"paginate": {
							 "previous": "قبلی",
							 "next": "بعدی",
							 "first": "اولین",
							 "last": "آخرین"
							}
						},
				"pagingType": "first_last_numbers",
				"order": [[ 2, "desc" ]],
				"pageLength": 3,
				"responsive": true
			});
		} );

$(document).ready(function() {
		$('#users').DataTable({
			"language": {
				"sSearch": "جستجو:",
				"sLengthMenu": "نمایش _MENU_ رکورد",
				"zeroRecords": "متاسفانه رکوردی یافت نشد.",
				"info": "نمایش _PAGE_ از _PAGES_",
				"infoEmpty": "رکوردی موجود نیست",
				"infoFiltered": "(فیلتر شده از _MAX_ رکورد)",
							"paginate": {
							 "previous": "قبلی",
							 "next": "بعدی",
							 "first": "اولین",
							 "last": "آخرین"
							}
						},
				"pagingType": "first_last_numbers",
				"order": [[ 0, "DESC" ]],
				"pageLength": 3,
				"responsive": true
			});
		} );
		
$(document).ready(function() {
		$('#grades').DataTable({
			"language": {
				"sSearch": "جستجو:",
				"sLengthMenu": "نمایش _MENU_ رکورد",
				"zeroRecords": "متاسفانه رکوردی یافت نشد.",
				"info": "نمایش _PAGE_ از _PAGES_",
				"infoEmpty": "رکوردی موجود نیست",
				"infoFiltered": "(فیلتر شده از _MAX_ رکورد)",
							"paginate": {
							 "previous": "قبلی",
							 "next": "بعدی",
							 "first": "اولین",
							 "last": "آخرین"
							}
						},
				"pagingType": "first_last_numbers",
				"order": [[ 1, "asc" ]],
				"pageLength": 15,
				"responsive": true
			});
		} );
		
$(document).ready(function() {
		$('#materials').DataTable({
			"language": {
				"sSearch": "جستجو:",
				"sLengthMenu": "نمایش _MENU_ رکورد",
				"zeroRecords": "متاسفانه رکوردی یافت نشد.",
				"info": "نمایش _PAGE_ از _PAGES_",
				"infoEmpty": "رکوردی موجود نیست",
				"infoFiltered": "(فیلتر شده از _MAX_ رکورد)",
							"paginate": {
							 "previous": "قبلی",
							 "next": "بعدی",
							 "first": "اولین",
							 "last": "آخرین"
							}
						},
				"pagingType": "first_last_numbers",
				"order": [[ 1, "asc" ]],
				"pageLength": 3,
				"responsive": true
			});
		} );
		
$(document).ready(function() {
		$('#exercise').DataTable({
			"language": {
				"sSearch": "جستجو:",
				"sLengthMenu": "نمایش _MENU_ رکورد",
				"zeroRecords": "متاسفانه رکوردی یافت نشد.",
				"info": "نمایش _PAGE_ از _PAGES_",
				"infoEmpty": "رکوردی موجود نیست",
				"infoFiltered": "(فیلتر شده از _MAX_ رکورد)",
							"paginate": {
							 "previous": "قبلی",
							 "next": "بعدی",
							 "first": "اولین",
							 "last": "آخرین"
							}
						},
				"pagingType": "first_last_numbers",
				"order": [[ 0, "asc" ]],
				"pageLength": 10,
				"responsive": true
			});
		} );
		
			</script>

<!-- bootbox library -->
<script src="../libs/js/bootbox.min.js" ></script>

<script type="text/javascript">

    function CheckChapter(val) {
        var element = document.getElementById('others');
        if (val == 'others') element.style.display = 'block';
        else element.style.display = 'none';
    }
	
	function CheckCourse(val) {
        document.getElementById('courseName').value = val.options[val.selectedIndex].text;
    }

</script> 

<script>
// JavaScript for deleting user
$(document).on('click', '.delete-course-object', function(){
 
    var courseid = $(this).attr('delete-course-id');
 	console.log(courseid);
    bootbox.confirm({
        message: "<h4>آیا از حذف درس مطمئن هستید؟</h4>",
        buttons: {
            confirm: {
                label: '<span class="glyphicon glyphicon-ok"></span> بله',
                className: 'btn-danger'
            },
            cancel: {
                label: '<span class="glyphicon glyphicon-remove"></span> خیر',
                className: 'btn-primary'
            }
        },
        callback: function (result) {
 
            if(result==true){
                $.post('delete_course.php', {
                    object_id: courseid
                }, function(data){
                    location.reload();
                }).fail(function() {
                    alert('عدم توانایی در حذف.');
                });
            }
        }
    });
 
    return false;
});

$(document).on('click', '.delete-object', function(){
 
    var id = $(this).attr('delete-id');
    bootbox.confirm({
        message: "<h4>آیا از حذف دانشجو مطمئن هستید؟</h4>",
        buttons: {
            confirm: {
                label: '<span class="glyphicon glyphicon-ok"></span> بله',
                className: 'btn-danger'
            },
            cancel: {
                label: '<span class="glyphicon glyphicon-remove"></span> خیر',
                className: 'btn-primary'
            }
        },
        callback: function (result) {
 
            if(result==true){
                $.post('delete_user.php', {
                    object_id: id
                }, function(data){
                    location.reload();
                }).fail(function() {
                    alert('عدم توانایی در حذف.');
                });
            }
        }
    });
 
    return false;
});

$(document).on('click', '.delete-mat-object', function(){
 
    var matid = $(this).attr('delete-mat-id');
 	console.log(matid);
    bootbox.confirm({
        message: "<h4>آیا از حذف جزوه مطمئن هستید؟</h4>",
        buttons: {
            confirm: {
                label: '<span class="glyphicon glyphicon-ok"></span> بله',
                className: 'btn-danger'
            },
            cancel: {
                label: '<span class="glyphicon glyphicon-remove"></span> خیر',
                className: 'btn-primary'
            }
        },
        callback: function (result) {
 
            if(result==true){
                $.post('delete_material.php', {
                    object_id: matid
                }, function(data){
                    location.reload();
                }).fail(function() {
                    alert('عدم توانایی در حذف.');
                });
            }
        }
    });
 
    return false;
});

$(document).on('click', '.delete-exe-object', function(){
 
    var exeid = $(this).attr('delete-exe-id');
 	console.log(exeid);
    bootbox.confirm({
        message: "<h4>آیا از حذف تمرین مطمئن هستید؟</h4>",
        buttons: {
            confirm: {
                label: '<span class="glyphicon glyphicon-ok"></span> بله',
                className: 'btn-danger'
            },
            cancel: {
                label: '<span class="glyphicon glyphicon-remove"></span> خیر',
                className: 'btn-primary'
            }
        },
        callback: function (result) {
 
            if(result==true){
                $.post('delete_exercise.php', {
                    object_id: exeid
                }, function(data){
                    location.reload();
                }).fail(function() {
                    alert('عدم توانایی در حذف.');
                });
            }
        }
    });
 
    return false;
});


</script> 
 
 
<!-- end the HTML page -->
</body>
</html>