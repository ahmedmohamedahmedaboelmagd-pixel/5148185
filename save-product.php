<?php
// حفظ منتج جديد في ملف products.json
header('Content-Type: application/json; charset=utf-8');

// استقبال البيانات من POST
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
// الصورة الرئيسية (Image1)
$image1 = isset($_POST['image']) ? trim($_POST['image']) : ''; 
// الصور الإضافية (جديد)
$image2 = isset($_POST['image2']) ? trim($_POST['image2']) : '';
$image3 = isset($_POST['image3']) ? trim($_POST['image3']) : '';
$image4 = isset($_POST['image4']) ? trim($_POST['image4']) : '';
// رابط الفيديو (جديد)
$video = isset($_POST['video']) ? trim($_POST['video']) : '';
$desc = isset($_POST['desc']) ? trim($_POST['desc']) : '';

// تم التعديل: الصورة الرئيسية مطلوبة، لكن الصور الأخرى والفيديو اختيارية
if (!$name || !$category || !$image1 || !$desc || $price < 0) {
    echo json_encode(['success' => false, 'message' => 'يرجى ملء الحقول المطلوبة (الاسم، الفئة، السعر، الصورة الرئيسية، الوصف) بشكل صحيح']);
    exit;
}

$file = __DIR__ . '/products.json';
$products = [];
if (file_exists($file)) {
    $products = json_decode(file_get_contents($file), true);
    if (!is_array($products)) $products = [];
}
if (!isset($products[$category])) $products[$category] = [];

// توليد معرف فريد
$maxId = 0;
foreach ($products[$category] as $p) {
    if (isset($p['id']) && preg_match('/^p(\d+)$/', $p['id'], $m)) {
        $num = intval($m[1]);
        if ($num > $maxId) $maxId = $num;
    }
}
$newId = 'p' . ($maxId + 1);

// تصفية الصور الإضافية للتأكد من أنها غير فارغة وتخزينها
$images = array_filter([$image2, $image3, $image4], 'strlen');

// بناء بيانات المنتج الجديدة
$newProduct = [
    'id' => $newId,
    'name' => $name,
    'price' => $price,
    'image' => $image1, // الصورة الرئيسية
    'images' => $images, // الصور الإضافية
    'video' => $video, // رابط الفيديو
    'desc' => $desc
];

// إضافة المنتج
$products[$category][] = $newProduct;

// حفظ الملف الجديد
if (file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
    echo json_encode(['success' => true, 'message' => 'تم إضافة المنتج بنجاح!', 'id' => $newId]);
} else {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ في حفظ ملف المنتجات']);
}

?>