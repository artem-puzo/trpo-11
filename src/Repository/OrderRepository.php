<?php

namespace App\Repository;

use App\Model\Order;
use RuntimeException;

// Хранит заказы в data/orders.json. Если этого файла ещё нет, начинаем с orders_seed.json.
class OrderRepository
{
    private string $file;
    private string $seedFile;

    public function __construct(string $file, string $seedFile)
    {
        $this->file = $file;
        $this->seedFile = $seedFile;
    }

    // все заказы в виде массивов (из JSON)
    public function all(): array
    {
        $source = is_file($this->file) ? $this->file : $this->seedFile;

        return $this->decode((string) @file_get_contents($source));
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $order) {
            if ($order['id'] === $id) {
                return $order;
            }
        }

        return null;
    }

    // сохраняет заказ и возвращает его номер
    public function save(Order $order): int
    {
        $handle = @fopen($this->file, 'c+');
        if ($handle === false) {
            throw new RuntimeException('Не удалось открыть файл заказов');
        }

        // блокировка, чтобы два запроса не записали заказ одновременно
        if (!flock($handle, LOCK_EX)) {
            fclose($handle);
            throw new RuntimeException('Не удалось заблокировать файл заказов');
        }

        try {
            $content = stream_get_contents($handle);

            if (trim($content) === '') {
                // файл только что создан - берём начальные данные
                $content = (string) @file_get_contents($this->seedFile);
            }

            // если JSON повреждён, decode бросит исключение и файл останется как был
            $orders = $this->decode($content);

            $order->id = $this->nextId($orders);
            $orders[] = $order->toArray();

            $json = json_encode($orders, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            if ($json === false) {
                throw new RuntimeException('Не удалось преобразовать заказ в JSON');
            }

            ftruncate($handle, 0);
            rewind($handle);
            if (fwrite($handle, $json) === false) {
                throw new RuntimeException('Не удалось записать заказ');
            }
            fflush($handle);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }

        return $order->id;
    }

    private function decode(string $json): array
    {
        $orders = json_decode($json, true);

        if (!is_array($orders)) {
            throw new RuntimeException('Файл заказов повреждён');
        }

        return $orders;
    }

    private function nextId(array $orders): int
    {
        $max = 0;
        foreach ($orders as $order) {
            if (($order['id'] ?? 0) > $max) {
                $max = $order['id'];
            }
        }

        return $max + 1;
    }
}
