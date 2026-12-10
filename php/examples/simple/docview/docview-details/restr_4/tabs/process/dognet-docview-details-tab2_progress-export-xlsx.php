<?php
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// ЭКСПОРТ ТАБЛИЦЫ «ВЫПОЛНЕНИЕ ПО ЭТАПАМ» (#docview-details-tab2) В EXCEL (.xlsx)
//
// Вызывается кнопкой «Экспорт в Excel» из
//   tabs/dognet-docview-details(restr_4)-tab2_progress.php
//
// Параметр: GET koddoc — код договора (dognet_docbase.koddoc)
// Библиотека: /dognet/_assets/_PHPOffice/vendor/autoload.php
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
date_default_timezone_set('Europe/Moscow');
// Предупреждения не должны попадать в тело xlsx-файла
ini_set('display_errors', 0);
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// Подключаемся к базе
require_once $_SERVER['DOCUMENT_ROOT'].'/_assets/drivers/db_connection.php';
require_once $_SERVER['DOCUMENT_ROOT'].'/_assets/drivers/db_controller.php';
$db_handle = new DBController();
// mysqlQuery() в карточке договора приходит из общего header — при прямом вызове подстрахуемся
if (! function_exists('mysqlQuery')) {
    require ($_SERVER['DOCUMENT_ROOT'].'/_assets/functions/funcSecure.inc.php');
}
// Расчётные функции карточки договора: StageSumChf(), StageZadolg()
require_once $_SERVER['DOCUMENT_ROOT'].'/dognet/php/examples/simple/docview/docview-details/dognet-docview-details-functions.inc.php';
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// Библиотека PHPOffice
require $_SERVER['DOCUMENT_ROOT'].'/dognet/_assets/_PHPOffice/vendor/autoload.php';
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// В vendor может лежать как PHPExcel (legacy), так и PhpSpreadsheet — приводим API к PHPExcel
$__xlsxLib = '';
if (class_exists('PHPExcel')) {
    $__xlsxLib = 'phpexcel';
} elseif (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    $__xlsxLib = 'phpspreadsheet';
    class_alias('\PhpOffice\PhpSpreadsheet\Spreadsheet', 'PHPExcel');
    class_alias('\PhpOffice\PhpSpreadsheet\Style\Alignment', 'PHPExcel_Style_Alignment');
    class_alias('\PhpOffice\PhpSpreadsheet\Style\Border', 'PHPExcel_Style_Border');
    class_alias('\PhpOffice\PhpSpreadsheet\Style\Fill', 'PHPExcel_Style_Fill');
    class_alias('\PhpOffice\PhpSpreadsheet\Style\NumberFormat', 'PHPExcel_Style_NumberFormat');
    class_alias('\PhpOffice\PhpSpreadsheet\IOFactory', 'PHPExcel_IOFactory');
}
if ($__xlsxLib === '') {
    header('HTTP/1.1 500 Internal Server Error');
    exit('Не найдена библиотека PHPExcel/PhpSpreadsheet в /dognet/_assets/_PHPOffice/vendor/autoload.php');
}
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// Параметры запроса
$varKoddoc = isset($_GET['koddoc']) ? (int) $_GET['koddoc'] : 0;
if ($varKoddoc <= 0) {
    header('HTTP/1.1 400 Bad Request');
    exit('Не указан код договора (koddoc)');
}
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// Данные договора: номер
$query_docbase = mysqlQuery('SELECT docnumber FROM dognet_docbase WHERE koddoc = '.$varKoddoc);
$row_docbase = mysqli_fetch_assoc($query_docbase);
if (! $row_docbase) {
    header('HTTP/1.1 404 Not Found');
    exit('Договор с кодом '.$varKoddoc.' не найден');
}
$docnumber = (string) $row_docbase['docnumber'];
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// Пересчитываем этапы тем же кодом, что и таб «Выполнение» (таблица #docview-details-tab2)
$query_getKalplan = mysqlQuery('SELECT * FROM dognet_dockalplan WHERE koddoc = '.$varKoddoc." AND koddel <> '99' ORDER BY numberstage ASC");
$stages = array();
$totalStage = 0.0;
$totalSumChf = 0.0;
$totalZadolg = 0.0;
while ($row_getKalplan = mysqli_fetch_array($query_getKalplan, MYSQLI_ASSOC)) {
    $kodkalplan = $row_getKalplan['kodkalplan'];
    $srokstage = $row_getKalplan['srokstage'];
    $objectready = $row_getKalplan['idobjectready'];
    $firstavans = '---';
    $expiry_date = '---';
    // Наличие авансов по этапу: берём аванс, поступивший ранее других
    $query_checkAvans = mysqlQuery('SELECT MIN(dateavans) as stageStartWork FROM dognet_docavans WHERE koddoc = '.$kodkalplan." AND koddel <> '99'");
    $row_checkAvans = mysqli_fetch_assoc($query_checkAvans);
    if ($row_checkAvans['stageStartWork'] != NULL) {
        $dateavans = new DateTime($row_checkAvans['stageStartWork']);
        // Срок выполнения этапа задан в днях
        if ($row_getKalplan['idsrokstage'] == 0) {
            $firstavans = $dateavans->format('d.m.Y');
            $srokdays = 0;
            if (is_string($srokstage)) {
                $srokdays = (int) $srokstage;
            }
            $expiry_date = $dateavans->add(new DateInterval('P'.$srokdays.'D'))->format('d.m.Y');
        } elseif ($row_getKalplan['idsrokstage'] == 1) {
            $firstavans = $dateavans->format('d.m.Y');
            $expiry_date = $srokstage;
        }
    } else {
        if ($srokstage != NULL && $srokstage != '') {
            $expiry_date = $srokstage;
        } else {
            if ($row_getKalplan['dateplan'] != NULL && $row_getKalplan['dateplan'] != '') {
                $expiry_date = date('d/m/Y', $row_getKalplan['dateplan']);
            } else {
                $expiry_date = '---';
            }
        }
        $firstavans = '---';
    }
    // Дата окончания гарантии по сроку гарантии в месяцах
    $query_checkChf = mysqlQuery('SELECT MIN(chetfdate) as stageEndWork FROM dognet_kalplanchf WHERE kodkalplan = '.$kodkalplan." AND koddel <> '99'");
    $row_checkChf = mysqli_fetch_assoc($query_checkChf);
    if ($row_checkChf['stageEndWork'] != NULL) {
        $date1chf = new DateTime($row_checkChf['stageEndWork']);
        if ($row_getKalplan['warranty_period'] != 0) {
            $srokdays = 0;
            if (is_string($row_getKalplan['warranty_period'])) {
                $srokdays = (int) $row_getKalplan['warranty_period'];
            }
            $expiry_warranty = $date1chf->add(new DateInterval('P'.$srokdays.'M'))->format('d.m.Y');
        } else {
            $expiry_warranty = '---';
        }
    } else {
        $expiry_warranty = 'Нет СФ';
    }
    // ----- ----- -----
    $summaStage = (float) $row_getKalplan['summastage'];
    $summaChf = (float) StageSumChf($kodkalplan);
    $summaZadolg = (float) StageZadolg($kodkalplan);
    $stages[] = array(
        'numberstage' => $row_getKalplan['numberstage'],
        'nameshotstage' => $row_getKalplan['nameshotstage'],
        'firstavans' => $firstavans,
        'expiry_date' => $expiry_date,
        'summastage' => $summaStage,
        'summachf' => $summaChf,
        'summazadolg' => $summaZadolg,
        'expiry_warranty' => $expiry_warranty,
        'objectready' => $objectready,
    );
    $totalStage += $summaStage;
    $totalSumChf += $summaChf;
    $totalZadolg += $summaZadolg;
}
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// СОЗДАЕМ И НАСТРАИВАЕМ КНИГУ
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
$objPHPExcel = new PHPExcel();
$properties = $objPHPExcel->getProperties();
$properties->setCreator('АТГС.Портал');
$properties->setCompany('АТГС');
$properties->setLastModifiedBy('АТГС.Портал');
$properties->setTitle('Выполнение по этапам');
$properties->setSubject('Договор № '.$docnumber);
$properties->setDescription('Экспорт таблицы «Выполнение по этапам» (договор № '.$docnumber.')');
$properties->setCategory('Договор');

$sheet = $objPHPExcel->getActiveSheet();
$sheet->setTitle('Выполнение по этапам');
$sheet->getDefaultStyle()->getFont()->setName('Arial');
$sheet->getDefaultStyle()->getFont()->setSize(10);
// Шапка документа
$sheet->setCellValue('A1', 'Выполнение по этапам по договору № '.$docnumber);
$sheet->mergeCells('A1:H1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
$sheet->setCellValue('A2', 'Сформировано: '.date('d.m.Y H:i'));
$sheet->mergeCells('A2:H2');
$sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(9);
// Заголовки столбцов — как в таблице на экране
$headers = array(
    'A' => 'Этап',
    'B' => 'Краткое наименование этапа',
    'C' => '1й аванс',
    'D' => 'Срок',
    'E' => 'Сумма этапа',
    'F' => 'Закрыто',
    'G' => 'Не закрыто',
    'H' => 'Гарантия до',
);
$line = 3;
foreach ($headers as $col => $title) {
    $sheet->setCellValue($col.$line, $title);
}
$headerRange = "A{$line}:H{$line}";
$sheet->getStyle($headerRange)->getFont()->setBold(true);
$sheet->getStyle($headerRange)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$sheet->getStyle($headerRange)->getFill()->getStartColor()->setRGB('F0F0F0');
$sheet
    ->getStyle($headerRange)
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)
    ->setWrapText(true);
$sheet->getRowDimension($line)->setRowHeight(30);
$lastHeaderLine = $line;
// Строки данных
$line++;
foreach ($stages as $stage) {
    $sheet->setCellValue("A{$line}", $stage['numberstage']);
    $sheet->setCellValue("B{$line}", (string) $stage['nameshotstage']);
    $sheet->setCellValue("C{$line}", (string) $stage['firstavans']);
    $sheet->setCellValue("D{$line}", (string) $stage['expiry_date']);
    $sheet->setCellValue("E{$line}", $stage['summastage']);
    $sheet->setCellValue("F{$line}", $stage['summachf']);
    $sheet->setCellValue("G{$line}", $stage['summazadolg']);
    $sheet->setCellValue("H{$line}", (string) $stage['expiry_warranty']);
    $sheet->getStyle("A{$line}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("C{$line}:D{$line}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("H{$line}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet
        ->getStyle("B{$line}")
        ->getAlignment()
        ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)
        ->setWrapText(true);
    // Этап со сроком «при условии готовности объекта» — как подсветка на экране
    if (! empty($stage['objectready'])) {
        $sheet->getStyle("D{$line}")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle("D{$line}")->getFill()->getStartColor()->setRGB('FAEEAA');
    }
    $line++;
}
// Итоги по договору
if (count($stages) === 0) {
    $sheet->setCellValue("A{$line}", 'По данному договору этапы не определены');
    $sheet->mergeCells("A{$line}:H{$line}");
    $sheet->getStyle("A{$line}")->getFont()->setItalic(true);
    $sheet->getStyle("A{$line}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $lastTotalLine = $line;
} else {
    $sheet->setCellValue("A{$line}", 'Итоги по договору :');
    $sheet->mergeCells("A{$line}:D{$line}");
    $sheet
        ->getStyle("A{$line}:D{$line}")
        ->getAlignment()
        ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $sheet->setCellValue("E{$line}", $totalStage);
    $sheet->setCellValue("F{$line}", $totalSumChf);
    $sheet->setCellValue("G{$line}", $totalZadolg);
    $sheet->getStyle("A{$line}:H{$line}")->getFont()->setBold(true);
    $lastTotalLine = $line;
}
// Формат денежных столбцов
$moneyRange = 'E'.($lastHeaderLine + 1).':G'.$lastTotalLine;
$sheet->getStyle($moneyRange)->getNumberFormat()->setFormatCode('# ##0.00');
$sheet->getStyle($moneyRange)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
// Границы таблицы: внутри — тонкая сетка (вертикальные и горизонтальные линии),
// снаружи — рамка. Псевдо-границы (getBorders()->getAllBorders()/getOutline()) в этой сборке
// PHPExcel применяются некорректно (сводятся к 'vertical'), поэтому только applyFromArray()
$tableRange = "A{$lastHeaderLine}:H{$lastTotalLine}";
$sheet->getStyle($tableRange)->applyFromArray(array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('rgb' => '000000'),
        ),
    ),
));
$sheet->getStyle($tableRange)->applyFromArray(array(
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_MEDIUM,
            'color' => array('rgb' => '000000'),
        ),
    ),
));
// Ширины столбцов и фиксация шапки
$columnWidths = array('A' => 7, 'B' => 55, 'C' => 13, 'D' => 14, 'E' => 16, 'F' => 16, 'G' => 16, 'H' => 14);
foreach ($columnWidths as $col => $width) {
    $sheet->getColumnDimension($col)->setWidth($width);
}
$sheet->freezePane('A'.($lastHeaderLine + 1));
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
// ОТДАЕМ ФАЙЛ В БРАУЗЕР
// ----- ----- ----- ----- ----- ----- ----- ----- ----- -----
$docnumberForFile = preg_replace('/[\\\\\\/\*\?\:\[\]\|"]/u', '-', $docnumber);
$fileSuffix = ($docnumberForFile !== '') ? '_'.$docnumberForFile : '';
$filenameAscii = 'Vypolnenie-po-etapam'.$fileSuffix.'_'.date('Y-m-d').'.xlsx';
$filenameUtf = 'Выполнение по этапам'.(($docnumberForFile !== '') ? ' '.$docnumberForFile : '').' '.date('d.m.Y').'.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$filenameAscii."\"; filename*=UTF-8''".rawurlencode($filenameUtf));
header('Cache-Control: max-age=0');
header('Pragma: public');
$writerType = ($__xlsxLib === 'phpspreadsheet') ? 'Xlsx' : 'Excel2007';
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, $writerType);
$objWriter->save('php://output');
$objPHPExcel->disconnectWorksheets();
unset($objPHPExcel);
exit;
