<?php

namespace App\Events;

use App\Models\Item;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class ItemChanged implements ShouldBroadcastNow
{
    /**
     * Payload sengaja array biasa, bukan model Item: TenantScope bersifat fail-closed,
     * jadi memuat ulang model tanpa user login akan gagal.
     */
    public function __construct(
        public int $tenantId,
        public string $action, // created | updated | deleted
        public array $item,
    ) {}

    public static function fromItem(Item $item, string $action): self
    {
        return new self(
            (int) $item->tenant_id, // dari barang yang tersimpan, bukan dari input
            $action,
            [
                'id' => (int) $item->id,
                'sku' => $item->sku,
                'name' => $item->name,
                'quantity' => (int) $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'version' => (int) $item->version,
            ],
        );
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel("tenants.{$this->tenantId}.items")];
    }

    public function broadcastAs(): string
    {
        return 'item.changed';
    }

    // Hanya dua hal ini yang dikirim: tanpa tenant_id dan tanpa nama pengguna.
    public function broadcastWith(): array
    {
        return ['action' => $this->action, 'item' => $this->item];
    }
}