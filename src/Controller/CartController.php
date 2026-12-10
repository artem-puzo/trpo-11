<?php

namespace App\Controller;

use App\Core\View;
use App\Model\CartService;
use App\Model\PageData;
use RuntimeException;

class CartController
{
    private View $view;
    private PageData $pages;
    private CartService $cart;

    public function __construct(View $view, PageData $pages, CartService $cart)
    {
        $this->view = $view;
        $this->pages = $pages;
        $this->cart = $cart;
    }

    // GET /cart
    public function index(): void
    {
        $data = [
            'title' => 'Корзина',
            'storeName' => $this->pages->load()['store_name'],
        ];

        try {
            if ($this->cart->isEmpty()) {
                $this->view->render('cart/empty', $data);
                return;
            }

            $data['lines'] = $this->cart->lines();
            $data['total'] = CartService::formatPrice($this->cart->total());
        } catch (RuntimeException $e) {
            http_response_code(500);
            $this->view->render('cart/empty', $data + ['error' => $e->getMessage()]);
            return;
        }

        $this->view->render('cart/index', $data);
    }

    // POST /cart/add
    public function add(): void
    {
        $id = $this->readInt('product_id');

        try {
            $ok = $id !== null && $this->cart->add($id);
        } catch (RuntimeException $e) {
            $ok = false;
        }

        $this->flash($ok ? 'success' : 'error', $ok ? 'Товар добавлен в корзину' : 'Не удалось добавить товар');
        $this->redirect($this->backUrl('/catalog'));
    }

    // POST /cart/update
    public function update(): void
    {
        $id = $this->readInt('product_id');
        $quantity = $this->readInt('quantity');

        $ok = $id !== null && $quantity !== null && $this->cart->setQuantity($id, $quantity);

        $this->flash($ok ? 'success' : 'error', $ok ? 'Количество изменено' : 'Количество должно быть целым числом больше нуля');
        $this->redirect('/cart');
    }

    // POST /cart/remove
    public function remove(): void
    {
        $id = $this->readInt('product_id');
        $ok = $id !== null && $this->cart->remove($id);

        $this->flash($ok ? 'success' : 'error', $ok ? 'Товар удалён из корзины' : 'Такого товара нет в корзине');
        $this->redirect('/cart');
    }

    // целое число из $_POST или null, если там мусор
    private function readInt(string $key): ?int
    {
        $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT);

        return $value === false ? null : $value;
    }

    // flash-сообщение живёт в сессии до первого показа (его забирает index.php)
    private function flash(string $type, string $text): void
    {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }

    // куда вернуться после добавления: только на свой адрес (начинается с одного "/")
    private function backUrl(string $default): string
    {
        $back = $_POST['back'] ?? '';

        if (is_string($back) && preg_match('#^/(?!/)#', $back) === 1) {
            return $back;
        }

        return $default;
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
