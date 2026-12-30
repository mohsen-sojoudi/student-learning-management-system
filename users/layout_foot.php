		</div>
	</div>
	</div>
	
    <!-- /container -->
 
<!-- jQuery library -->
<script src="<?php echo $home_url ?>/libs/js/jquery-3.2.1.min.js" ></script>

 
<!-- Bootstrap JavaScript -->
<script src="<?php echo $home_url ?>/libs/js/bootstrap.min.js" ></script>

<!-- bootbox library -->
<script src="<?php echo $home_url ?>/libs/js/bootbox.min.js" ></script>

<!-- Datatable Javascript -->
<script src="<?php echo $home_url ?>/libs/js/jquery.dataTables.min.js" ></script>
<script src="<?php echo $home_url ?>/libs/js/dataTables.bootstrap.min.js" ></script>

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

$(document).ready(function() {
		$('#stdMaterial').DataTable({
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
				"order": [[ 1, "desc" ]],
				"pageLength": 3,
				"responsive": true
			});
		} );
$(document).ready(function() {
		$('#stdGrade').DataTable({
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
				"order": [[ 1, "desc" ]],
				"pageLength": 3,
				"responsive": true
			});
		} );

</script> 
 

<!-- end HTML page -->
</body>
</html>