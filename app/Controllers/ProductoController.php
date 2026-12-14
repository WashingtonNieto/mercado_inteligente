<?php
declare(strict_types=1);

require_once APP_PATH . '/models/ProductoModel.php';
require_once APP_PATH . '/models/CategoriaModel.php';
require_once APP_PATH . '/models/TiendaModel.php';

class ProductoController extends Controller
{
    private ProductoModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new ProductoModel();
    }

    public function index(): void
    {
        $idHogar   = (int) $_SESSION['id_hogar'];
        $catModel  = new CategoriaModel();
        $tndModel  = new TiendaModel();

        $this->view('productos/index', [
            'titulo'     => 'Catálogo de Productos',
            'productos'  => $this->model->getAllByHogar($idHogar),
            'categorias' => $catModel->getAll(),
            'tiendas'    => $tndModel->getAllByHogar($idHogar)
        ]);
    }

    public function store(): void
    {
        $this->validatePostCsrf();
        $idHogar = (int) $_SESSION['id_hogar'];

        $nombre = Security::cleanString($_POST['nombre_estandar'] ?? '');
        if (mb_strlen($nombre) < 2) {
            Security::setFlash('error', 'El nombre del producto es obligatorio.');
            $this->redirect('producto/index');
        }

        $rutaImagen = $this->handleImageUpload('imagen') ?? 'uploads/productos/default.png';

        $this->model->create($idHogar, [
            'id_categoria'    => (int) ($_POST['id_categoria'] ?? 1),
            'nombre_estandar' => $nombre,
            'marca'           => Security::cleanString($_POST['marca'] ?? ''),
            'codigo_barras'   => Security::cleanString($_POST['codigo_barras'] ?? ''),
            'unidad_base'     => in_array($_POST['unidad_base'] ?? '', ['g', 'ml', 'u'], true) ? $_POST['unidad_base'] : 'u',
            'contenido_neto'  => max(0.01, (float) ($_POST['contenido_neto'] ?? 1)),
            'es_destacado'    => isset($_POST['es_destacado']) ? 1 : 0,
            'stock_minimo'    => max(0, (float) ($_POST['stock_minimo'] ?? 1)),
            'ubicacion_casa'  => Security::cleanString($_POST['ubicacion_casa'] ?? 'Alacena'),
            'ruta_imagen'     => $rutaImagen
        ]);

        Security::setFlash('success', 'Producto añadido al catálogo e inventario.');
        $this->redirect('producto/index');
    }

    public function update(): void
    {
        $this->validatePostCsrf();
        $idHogar    = (int) $_SESSION['id_hogar'];
        $idProducto = (int) ($_POST['id_producto'] ?? 0);

        $nuevaImagen = $this->handleImageUpload('imagen');

        $this->model->update($idProducto, $idHogar, [
            'id_categoria'    => (int) ($_POST['id_categoria'] ?? 1),
            'nombre_estandar' => Security::cleanString($_POST['nombre_estandar'] ?? ''),
            'marca'           => Security::cleanString($_POST['marca'] ?? ''),
            'codigo_barras'   => Security::cleanString($_POST['codigo_barras'] ?? ''),
            'unidad_base'     => in_array($_POST['unidad_base'] ?? '', ['g', 'ml', 'u'], true) ? $_POST['unidad_base'] : 'u',
            'contenido_neto'  => max(0.01, (float) ($_POST['contenido_neto'] ?? 1)),
            'es_destacado'    => isset($_POST['es_destacado']) ? 1 : 0,
            'stock_minimo'    => max(0, (float) ($_POST['stock_minimo'] ?? 1)),
            'ubicacion_casa'  => Security::cleanString($_POST['ubicacion_casa'] ?? 'Alacena'),
            'ruta_imagen'     => $nuevaImagen
        ]);

        Security::setFlash('success', 'Producto actualizado correctamente.');
        $this->redirect('producto/index');
    }

    public function delete(): void
    {
        $this->validatePostCsrf();
        $idHogar    = (int) $_SESSION['id_hogar'];
        $idProducto = (int) ($_POST['id_producto'] ?? 0);

        $this->model->delete($idProducto, $idHogar);
        Security::setFlash('info', 'Producto retirado del catálogo activo.');
        $this->redirect('producto/index');
    }

    // --- ENDPOINTS PARA ALIAS DE TIRILLA ---
    public function aliases(string $idProducto): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $prod = $this->model->findById((int) $idProducto, $idHogar);
        if (!$prod) {
            $this->json(['ok' => false, 'msg' => 'Producto no encontrado'], 404);
        }
        $this->json(['ok' => true, 'aliases' => $this->model->getAliasesByProducto((int) $idProducto)]);
    }

    public function storeAlias(): void
    {
        $this->validatePostCsrf();
        $idProducto   = (int) ($_POST['id_producto'] ?? 0);
        $idTienda     = (int) ($_POST['id_tienda'] ?? 0);
        $textoTirilla = Security::cleanString($_POST['texto_tirilla'] ?? '');

        if ($idProducto > 0 && mb_strlen($textoTirilla) >= 2) {
            $this->model->addAlias($idProducto, $idTienda ?: null, $textoTirilla);
            Security::setFlash('success', 'Alias de tirilla vinculado al producto.');
        } else {
            Security::setFlash('error', 'Ingresa el texto exacto como aparece en el recibo.');
        }
        $this->redirect('producto/index');
    }

    public function deleteAlias(): void
    {
        $this->validatePostCsrf();
        $idHogar = (int) $_SESSION['id_hogar'];
        $idAlias = (int) ($_POST['id_alias'] ?? 0);

        $this->model->deleteAlias($idAlias, $idHogar);
        Security::setFlash('info', 'Alias eliminado.');
        $this->redirect('producto/index');
    }

    /**
     * Valida y guarda foto de producto (JPG, PNG, WEBP máx 3MB)
     */
    private function handleImageUpload(string $fieldName): ?string
    {
        if (empty($_FILES[$fieldName]['name']) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmpName = $_FILES[$fieldName]['tmp_name'];
        $size    = $_FILES[$fieldName]['size'];

        if ($size > 3 * 1024 * 1024) {
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($tmpName);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime])) {
            return null;
        }

        $uploadDir = ROOT_PATH . '/public/uploads/productos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = 'prod_' . uniqid('', true) . '.' . $allowed[$mime];
        if (move_uploaded_file($tmpName, $uploadDir . $fileName)) {
            return 'uploads/productos/' . $fileName;
        }

        return null;
    }
}
