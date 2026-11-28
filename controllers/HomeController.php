<?php

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/News.php';
require_once __DIR__ . '/../models/Category.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class HomeController extends Controller
{
    private $newsModel;
    private $categoryModel;

    public function __construct($pdo)
    {
        $this->newsModel = new News($pdo);
        $this->categoryModel = new Category($pdo);
    }

    public function index()
    {
        $this->viewPublic('home/index', [
            'pageTitle'  => 'Home',
            'news'       => $this->newsModel->getAll(),
            'categories' => $this->categoryModel->getAll()
        ]);
    }

    public function category($id_category = null)
    {
        if (empty($id_category)) {
            $this->redirect('');
        }

        $category = $this->categoryModel->getById($id_category);

        if (!$category) {
            http_response_code(404);
            echo "Kategori tidak ditemukan.";
            exit;
        }

        $this->viewPublic('home/index', [
            'pageTitle'        => 'Category: ' . $category['name'],
            'news'             => $this->newsModel->getByCategoryId($id_category),
            'categories'       => $this->categoryModel->getAll(),
            'activeCategoryId' => $id_category
        ]);
    }

    public function news($slug = null)
    {
        if (empty($slug)) {
            $this->redirect('');
        }

        $newsItem = $this->newsModel->getBySlug($slug);
        if (!$newsItem) {
            http_response_code(404);
            echo "Berita tidak ditemukan.";
            exit;
        }
        $this->viewPublic('home/detail', [
            'pageTitle' => $newsItem['title'],
            'news'      => $newsItem
        ]);
    }

    public function pdf($slug = null)
    {
        if (empty($slug)) {
            $this->redirect('');
        }

        $newsItem = $this->newsModel->getBySlug($slug);
        if (!$newsItem) {
            http_response_code(404);
            echo "Berita tidak ditemukan.";
            exit;
        }

        // Gambar dijadikan base64 supaya pasti kebaca di PDF
        $imageData = null;
        if (!empty($newsItem['image'])) {
            $imagePath = __DIR__ . '/../uploads/' . $newsItem['image'];
            if (file_exists($imagePath)) {
                $mime = mime_content_type($imagePath);
                $imageData = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($imagePath));
            }
        }

        // Render view khusus PDF jadi string HTML
        ob_start();
        $news = $newsItem;
        require __DIR__ . '/../views/home/pdf.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($newsItem['slug'] . '.pdf', ['Attachment' => true]);
        exit;
    }
}
