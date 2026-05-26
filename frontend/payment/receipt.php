<?php
/* ================== CONNECT DB ================== */
include __DIR__ . '/../../backend/connection/conndb.php';


session_set_cookie_params([
    'path' => '/',
    'httponly' => true
]);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}
if (!isset($_GET['id'])) { 
    die("Id Not Found");
}

$id = (int)$_GET['id'];


/* ================== PDF PATH ================== */
$receiptPdf = "/receipt-".$id.".pdf";



// ==================== Fetch Member + Giver ====================
$sql = "
 SELECT
       p.id AS paymentId,
            p.advAllowance AS p_advAllowance,
    p.newAdvAllowance AS p_newAdvAllowance,
    p.totalBody AS totalBody,
    p.totalAdvAllowance AS totalAdvAllowance, 
    p.bodyPay AS bodyPay, 
    p.totalPay AS totalPay,
    p.balance AS balance,
    p.calEnd AS calEnd ,
    p.mark AS mark,
    m.*
    FROM Payment p
    INNER JOIN Member m ON p.memberId = m.id
    WHERE p.id = ?

";

$stmt = sqlsrv_query($conn, $sql, [$id]);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$receipt= null;


while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    if (!$receipt) {
        $receipt = $row;
    }

 
}
/* ===== แยก bodyPay ===== */
$bodyStart = null;
$bodyEnd   = null;

if (!empty($receipt['bodyPay'])) {

    $parts = explode('-', $receipt['bodyPay']);

    $bodyStart = (int)$parts[0];
    $bodyEnd   = isset($parts[1]) ? (int)$parts[1] : (int)$parts[0];

    /* ===== ดึง bodyId ที่อยู่ในช่วงจริง ===== */
    $sql2 = "SELECT bodyId 
             FROM PassMember 
             WHERE bodyId BETWEEN ? AND ?
             ORDER BY bodyId ASC";

    $stmt2 = sqlsrv_query($conn, $sql2, [$bodyStart, $bodyEnd]);
    if ($stmt2 === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $bodyIds = [];
    while ($r = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
        $bodyIds[] = (int)$r['bodyId'];
    }

     $bodyText = formatBodyRanges($bodyIds);
}

$bodyIds = [];

$sql2 = "SELECT bodyId 
         FROM PassMember 
         WHERE bodyId BETWEEN ? AND ?
         ORDER BY bodyId ASC";

$stmt2 = sqlsrv_query($conn, $sql2, [$bodyStart, $bodyEnd]);
while ($r = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
    $bodyIds[] = (int)$r['bodyId'];
}

function formatBodyRanges($nums) {
    if (empty($nums)) return '';

    $ranges = [];
    $start = $nums[0];
    $prev  = $nums[0];

    for ($i = 1; $i < count($nums); $i++) {
        if ($nums[$i] == $prev + 1) {
            $prev = $nums[$i];
        } else {
            $ranges[] = [$start, $prev];
            $start = $nums[$i];
            $prev  = $nums[$i];
        }
    }
    $ranges[] = [$start, $prev];

    $texts = [];
    foreach ($ranges as [$s, $e]) {
        $texts[] = ($s == $e) ? $s : "$s-$e";
    }
    return implode(' , ', $texts);
}


?>

<?php
$defaultTitles = ['นาย', 'นางสาว', 'นาง'];
$isOtherTitle = !in_array($receipt['title'], $defaultTitles);
?>

<?php
function thaiBahtText($number)
{
    $number = number_format($number, 2, '.', '');
    list($baht, $satang) = explode('.', $number);

    $txtnum1 = ['ศูนย์','หนึ่ง','สอง','สาม','สี่','ห้า','หก','เจ็ด','แปด','เก้า','สิบ'];
    $txtnum2 = ['','สิบ','ร้อย','พัน','หมื่น','แสน','ล้าน'];

    $convert = function($num) use ($txtnum1, $txtnum2) {
        $num = ltrim($num, '0');
        if ($num == '') return '';
        $len = strlen($num);
        $result = '';
        for ($i = 0; $i < $len; $i++) {
            $n = $num[$i];
            if ($n != 0) {
                if ($i == $len-1 && $n == 1 && $len > 1) {
                    $result .= 'เอ็ด';
                } elseif ($i == $len-2 && $n == 2) {
                    $result .= 'ยี่';
                } elseif ($i == $len-2 && $n == 1) {
                    $result .= '';
                } else {
                    $result .= $txtnum1[$n];
                }
                $result .= $txtnum2[$len-$i-1];
            }
        }
        return $result;
    };

    $bahtText = $convert($baht) . 'บาท';

    if ($satang == '00') {
        return $bahtText . 'ถ้วน';
    } else {
        return $bahtText . $convert($satang) . 'สตางค์';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <style>
    body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
    }


    .navbar {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        margin: 0 !important;
        z-index: 2000;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        position: fixed !important;
        top: 64px;
        /* ติดใต้ navbar */
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);

        z-index: 1500;
        overflow-y: auto;
    }


    .form-container {

        background: #fff;
        padding: 40px;
        width: 100%;
        max-width: 900px;
        margin: 40px auto;
        /* เว้นระยะบน–ล่าง + จัดกลาง */
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
    }





    .btn-print {
        width: 20%;
        padding: 12px;
        background: #28a745;
        border: none;
        color: #fff;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;

    }

    .print-action {
        display: flex;
        justify-content: center;
        /* กลางแนวนอน */
        margin: 20px 0;
    }


    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
        }
    }

    .page-container {
        padding: 0px;
        width: 100%;
        max-width: 900px;
    }

    .form-section {
        margin-top: 20px;
    }

    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* h2 อยู่ตรงกลาง */
        margin: 20px;
    }

    .page-title {
        font-size: 28px;
        color: #34495e;

        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .header-action {
        width: 100%;
        display: flex;
        justify-content: flex-end;
        /* ปุ่มไปขวา */
    }

    .main-content {
        margin-left: 240px;
        /* เว้น sidebar */
        padding: 20px;
    }

    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* h2 อยู่ตรงกลาง */
        margin: 20px;
    }











    /* Toast */

    /* Toast */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #22c55e;
        /* เขียวแบบ next.js */
        color: #fff;
        padding: 14px 20px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        opacity: 0;
        transform: translateY(-20px);
        transition: all 0.4s ease;
        z-index: 9999;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .swal-toast-below-navbar {
        margin-top: 80px;
    }




    /* ===== CONTENT ===== */
    /* .content {
        margin-left: 240px;
        padding-top: 64px;
    } */
    content {
        margin-left: 240px;
        padding-top: 64px;
    }


    .swal-toast-below-navbar {
        margin-top: 80px;
        /* 🔧 ปรับตามความสูง navbar */
    }

    html,
    body {
        /* height: 100%; */
        margin: 0;
    }

    body {
        display: flex;
        flex-direction: column;
    }



    .page-title {
        font-size: 28px;
        color: #34495e;

        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .header-action {
        width: 100%;
        display: flex;
        justify-content: flex-end;
        /* ปุ่มไปขวา */
    }

    /* .receipt-wrapper {
    width: 200mm;
    min-height: 297mm;
    margin: 0 auto;
    background: #fff;
} */

    .receipt-wrapper {
        width: 210mm;
        min-height: 200mm;
        margin: 0 auto;
    }



    /* ===== ใบเสร็จราชการ ===== */
    .receipt-paper {
        font-family: "TH Sarabun New", Arial, sans-serif;
        font-size: 18px;
        color: #000;
        background: #fff;
        padding: 40px 50px;
        max-width: 800px;
        margin: auto;
        box-shadow: none;
        border-radius: 0;
    }

    /* ส่วนหัว */
    .receipt-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .receipt-logo {
        height: 160px;
        position: static;
        /* ✅ ห้าม relative */
    }

    .receipt-header-center {
        flex: 1;
        text-align: center;
    }

    .receipt-title {
        font-size: 22px;
        font-weight: bold;
        margin: 0;
        line-height: 1.4;
        text-align: center;
    }

    /* เส้นประ */
    .line {
        border-bottom: 1px dotted #000;
        display: inline-block;
        height: 20px;
        vertical-align: bottom;
    }

    .short {
        width: 120px;
    }

    .medium {
        width: 200px;
    }

    .long {
        width: 350px;
    }

    /* ย่อหน้า */
    .section {
        margin-top: 12px;
    }

    .indent {
        margin-left: 30px;
    }



    .footer-sign {
        margin-top: 40px;
        display: flex;
        justify-content: center;

        gap: 80px;

        text-align: center;
    }

    .footer-sign>div {
        width: 250px;
    }



    .sign-line {
        text-align: center;
    }

    .sign-line {
        width: 180px;
        margin: 0 auto 12px auto;
        border-bottom: 1px dotted #000;
    }

    .name-line {
        text-align: center;
        white-space: nowrap;
        /* บังคับให้อยู่บรรทัดเดียว */
    }

    .line-name {
        display: inline-block;
        /* สำคัญมาก */
        width: 260px;
        /* ปรับความยาวเส้นได้ */
        border-bottom: 1px dotted #000;
        height: 1em;
        vertical-align: middle;
    }


    .receipt-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
        margin-top: 0;
        /* ✅ */
    }



    .receipt-right .row {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .book-inline {
        display: inline-flex;
        align-items: baseline;
        /* สำคัญมาก */
        gap: 6px;
    }

    .date-inline {
        display: inline-flex;
        align-items: baseline;
        /* ให้ตัวอักษรอยู่ระดับเดียวกัน */
        gap: 6px;
    }

    .line {
        display: inline-block;
        border-bottom: 1px dotted #000;
        min-width: 120px;
        text-align: left;
        padding-left: 4px;
    }

    .line {
        display: inline-block;
        border-bottom: 1px dotted #000;
        min-width: 120px;
        /* ให้เส้นยาว */
        text-align: left;
    }


    .receipt {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
        position: static;
        /* ✅ ห้าม relative */
        margin-top: -40px;
        /* ถ้าต้องการขยับ ใช้ margin */
        margin-left: auto;
        /* แทน left:-180px */
    }

    .line.short {
        display: inline-block;
        min-width: 80px;
        border-bottom: 1px solid #000;
        text-align: center;
    }

    /* ===== PRINT ONLY FORM CONTAINER ===== */

    .receipt-body {
        position: static;
        /* ❌ ห้าม relative */
        margin-top: 0;
    }

    .section,


    @media print {

        @page {
            size: A4;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .form-container {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 0;
            box-shadow: none;
        }

        .receipt-wrapper {
            width: 210mm;
            min-height: 297mm;
        }

        .print-action {
            display: none !important;
        }


    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script> <!-- ภาษาไทย -->


</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>
    <div class="main-content">
        <div class="page-container">

            <input type="hidden" name="id" value="<?= $id ?>">


            <div class="form-container">
                <div class="receipt-wrapper">
                    <div class="receipt-paper">
                        <h3 class='receipt-title'>การฌาปนกิจสงเคราะห์กรมพัฒนาที่ดิน</h2>
                            <div class="receipt-header">
                                <img src="/public/logo1.png" class="receipt-logo">

                                <div class="receipt-right">
                                    <div class="book-inline">
                                        <span>เล่มที่</span>
                                        <span class="line medium">278</span>
                                    </div>
                                    <br>
                                    <div class="book-inline">
                                        <span>เลขที่</span>
                                        <span class=" line medium"><?= $receipt['paymentId'] ?></span>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="receipt">
                        <div class="section">
                            <span>กรมพัฒนาที่ดิน</span><br>
                            <br>

                            <!--  วันที่ <span class="line medium">
                        
                            </span> -->
                            <div class="date-inline">
                                <span>วันที่</span>
                                <span class="line medium">
                                    <?= $receipt['createdAt']
                ? $receipt['createdAt']->modify('+543 years')->format('d/m/Y')
                : '' ?>
                                </span>
                            </div>
                        </div>

                    </div>
                    <div class="receipt-body">
                        <div class="section">
                            <div class="date-inline">
                                ได้รับเงินจาก
                                <span class="line long">
                                    <?= htmlspecialchars($receipt['title']. ' ' .$receipt['firstName'].' '.$receipt['lastName']) ?>
                                </span>
                            </div>
                        </div>
                        <br>
                        <div class="section">
                            <div class="date-inline">
                                เลขทะเบียนที่ <span class="line medium"><?= $receipt['memberCode'] ?></span>
                                กอง/สำนักงานพัฒนาที่ดินเขต <span class="line medium"></span>
                            </div>
                        </div>
                        <br>
                        <div class="section">ดังต่อไปนี้</div>

                        <div class="section indent">
                            <div class="date-inline">
                                1. เงินค่าสมัครจำนวน
                                <span class="line medium">-</span> บาท
                            </div>
                        </div>

                        <div class="section indent">
                            <div class="date-inline">
                                2. เงินสงเคราะห์ล่วงหน้า จำนวน
                                <span class="line medium">-</span> บาท
                            </div>
                        </div>

                        <div class="section indent">
                            3. เงินสงเคราะห์
                        </div>

                        <?php
    ?>
                        <div class="section indent body-item">
                            <div class="date-inline">
                                ชำระตั้งแต่ศพที่
                                <span class="line medium"><?= $bodyText ?></span>
                                ศพละ 20 บาท
                            </div>
                        </div>




                    </div>
                    <br>

                    <div class="section">
                        <div class="date-inline">
                            รวม <span class="line medium"><?= number_format($receipt['totalPay'],2) ?></span> บาท
                            <span class="line medium">(<?= thaiBahtText($receipt['totalPay']) ?>)</span>
                        </div>
                    </div>

                    <div class="section">ได้จ่ายถูกต้องแล้ว</div>

                    <div class="footer-sign">
                        <div>
                            <div class="sign-line"></div><br>
                            <div class="name-line">
                                (<span class="line-name"></span>)
                            </div><br>
                            ผู้รับเงิน
                        </div>

                        <div>
                            <div class="sign-line"></div><br>
                            <div class="name-line">
                                (<span class="line-name"></span>)
                            </div><br>
                            เหรัญญิก
                        </div>
                    </div>


                    <!-- <div style="page-break-before: always;"></div> -->
                </div>
                <div class="print-action">
                    <button onclick="printReceipt()" class="btn-print">
                        บันทึกใบเสร็จ
                    </button>
                </div>
            </div>


        </div>

    </div>

    </div>

    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
async function printReceipt() {
    const id = <?= json_encode($id) ?>;
    const fileName = 'Receipt' + id + '.pdf';
    const element = document.querySelector('.receipt-wrapper');
    /*  const opt = {
          margin: [-100, 10, 70, 10],
          filename: fileName,
          html2canvas: {
              scale: 2
          },
          jsPDF: {
              unit: 'mm',
              format: 'a4',
              orientation: 'portrait'
          }
      };*/

    const opt = {
        margin: [10, 10, 10, 10], // ห้ามติดลบ
        filename: fileName,
        html2canvas: {
            scale: 2,
            scrollY: 0
        },
        jsPDF: {
            unit: 'mm',
            format: 'a4',
            orientation: 'portrait'
        }
    };


    // แปลงเป็น arraybuffer แล้วสร้าง Blob ใหม่
    const arrayBuffer = await html2pdf().set(opt).from(element).outputPdf('arraybuffer');
    const pdfBlob = new Blob([arrayBuffer], {
        type: 'application/pdf'
    });

    const formData = new FormData();
    formData.append('pdf', pdfBlob, fileName);

    const response = await fetch('/backend/function/payment/save/save_pdf.php', {
        method: 'POST',
        body: formData
    });

    const result = await response.json();
    if (result.success) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'บันทึกไฟล์ PDF สำเร็จ ' + fileName,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            customClass: {
                popup: 'swal-toast-below-navbar'
            }
        });

    } else {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: result.message || 'เกิดข้อผิดพลาดในการบันทึก PDF',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            customClass: {
                popup: 'swal-toast-below-navbar'
            }
        });
    }

}
</script>

</html>