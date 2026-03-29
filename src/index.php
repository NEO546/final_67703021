<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบจัดการข้อมูลสมาชิก (Final)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 p-8 font-sans">
    <div class="max-w-6xl mx-auto bg-white p-8 rounded-xl shadow-lg border-t-4 border-blue-600">
        <h2 class="text-3xl font-extrabold mb-6 text-gray-800">👥 ระบบจัดการข้อมูลสมาชิก (67703021)</h2>
        
        <div class="bg-blue-50 p-6 rounded-lg mb-8 border border-blue-100 shadow-sm">
            <h3 class="text-lg font-bold text-blue-800 mb-4" id="formTitle">เพิ่มสมาชิกใหม่</h3>
            <form id="memberForm">
                <input type="hidden" name="action" id="action" value="insert">
                <input type="hidden" name="edit_id" id="edit_id">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="member_id" id="member_id" placeholder="รหัสนักศึกษา/บุคลากร" required class="p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <input type="text" name="fullname" id="fullname" placeholder="ชื่อ-นามสกุล" required class="p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <input type="text" name="faculty" id="faculty" placeholder="คณะต้นสังกัด" required class="p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="submit" id="btnSubmit" class="bg-blue-600 text-white font-bold px-6 py-2 rounded-lg hover:bg-blue-700 transition shadow-md">บันทึกข้อมูล</button>
                    <button type="button" id="btnCancel" class="bg-gray-500 text-white font-bold px-6 py-2 rounded-lg hover:bg-gray-600 transition shadow-md hidden" onclick="resetForm()">ยกเลิก</button>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
            <table class="w-full border-collapse bg-white text-left">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-4 font-semibold border-b">รหัส</th>
                        <th class="p-4 font-semibold border-b">ชื่อ-นามสกุล</th>
                        <th class="p-4 font-semibold border-b">คณะ</th>
                        <th class="p-4 font-semibold border-b text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php
                    $stmt = $conn->query("SELECT * FROM members ORDER BY id DESC");
                    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr class='hover:bg-gray-50'>
                            <td class='p-4 text-gray-800 font-medium'>{$row['member_id']}</td>
                            <td class='p-4 text-gray-600'>{$row['fullname']}</td>
                            <td class='p-4 text-gray-600'>{$row['faculty']}</td>
                            <td class='p-4 text-center'>
                                <button onclick='editMember({$row['id']})' class='bg-yellow-500 text-white px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-yellow-600 transition shadow-sm mr-1'>แก้ไข</button>
                                <button onclick='deleteMember({$row['id']})' class='bg-red-500 text-white px-3 py-1.5 rounded-md text-sm font-semibold hover:bg-red-600 transition shadow-sm'>ลบ</button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // บันทึก/อัปเดตข้อมูล (AJAX)
        $('#memberForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: 'action/member_action.php',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({
                        title: 'สำเร็จ!',
                        text: 'บันทึกข้อมูลเรียบร้อยแล้ว',
                        icon: 'success',
                        confirmButtonColor: '#2563eb'
                    }).then(() => location.reload());
                }
            });
        });

        // ดึงข้อมูลมาโชว์ในฟอร์มเพื่อแก้ไข
        function editMember(id) {
            $.post('action/member_action.php', {action: 'get_member', id: id}, function(data) {
                let member = JSON.parse(data);
                $('#action').val('update');
                $('#edit_id').val(member.id);
                $('#member_id').val(member.member_id);
                $('#fullname').val(member.fullname);
                $('#faculty').val(member.faculty);
                $('#formTitle').text('แก้ไขข้อมูลสมาชิก');
                $('#btnSubmit').text('อัปเดตข้อมูล').removeClass('bg-blue-600 hover:bg-blue-700').addClass('bg-yellow-500 hover:bg-yellow-600');
                $('#btnCancel').removeClass('hidden');
            });
        }

        // รีเซ็ตฟอร์มกลับเป็นโหมดเพิ่มข้อมูล
        function resetForm() {
            $('#memberForm')[0].reset();
            $('#action').val('insert');
            $('#formTitle').text('เพิ่มสมาชิกใหม่');
            $('#btnSubmit').text('บันทึกข้อมูล').removeClass('bg-yellow-500 hover:bg-yellow-600').addClass('bg-blue-600 hover:bg-blue-700');
            $('#btnCancel').addClass('hidden');
        }

        // ลบข้อมูลพร้อม Alert ยืนยัน (ได้คะแนนพิเศษ)
        function deleteMember(id) {
            Swal.fire({
                title: 'ยืนยันการลบข้อมูล?',
                text: "หากลบแล้วจะไม่สามารถกู้คืนได้!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'ใช่, ลบเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('action/member_action.php', {action: 'delete', id: id}, function() {
                        Swal.fire({
                            title: 'ลบสำเร็จ!',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => location.reload());
                    });
                }
            });
        }
    </script>
</body>
</html>