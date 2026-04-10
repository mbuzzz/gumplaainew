# 📦 Gumpla UI Component Reference

Design system berbasis **Tailwind v4**, **Lucide Icons**, dan **Alpine.js**.

---

## 🔑 Cara Pakai Lucide Icons

```blade
<x-lucide-search class="w-5 h-5 text-gray-500" />
<x-dynamic-component :component="'lucide-' . $iconName" class="w-4 h-4" />
```
Referensi icon: https://lucide.dev/icons/

---

## 📐 Layout

### `<x-ui.page-header>` — Glassmorphic header
```blade
<x-ui.page-header title="Manajemen Siswa" description="Kelola data siswa." icon="users"
    :breadcrumbs="[['label'=>'Kesiswaan','url'=>'/'], ['label'=>'Siswa']]">
    <x-slot name="actions">
        <x-buttons.button icon="plus">Tambah</x-buttons.button>
    </x-slot>
</x-ui.page-header>
```

### `<x-ui.tabs>` — Tab navigation
```blade
<x-ui.tabs :tabs="[
    ['key'=>'info',   'label'=>'Info',   'icon'=>'info'],
    ['key'=>'jadwal', 'label'=>'Jadwal', 'icon'=>'calendar', 'badge'=>5],
]" active="info" />
<x-ui.tabs :tabs="[...]" :pills="true" /> {{-- pill style --}}
```

### `<x-ui.divider>` — Separator
```blade
<x-ui.divider />
<x-ui.divider label="atau" />
```

---

## 🃏 Cards

### `<x-cards.card>` — Container utama
```blade
<x-cards.card>Konten</x-cards.card>
<x-cards.card :interactive="true">Hover effect</x-cards.card>
<x-cards.card :glass="true" shadow="md">Glass card</x-cards.card>
<x-cards.card>
    <x-slot name="header"><h3>Judul</h3></x-slot>
    Konten
    <x-slot name="footer">Footer info</x-slot>
</x-cards.card>
```
Props: `interactive`, `glass`, `padding`, `rounded` (xl/2xl/3xl), `shadow` (none/sm/md/lg), `border`, `hover`

### `<x-cards.stat>` — Metric card dashboard
```blade
<x-cards.stat label="Total Siswa" value="1,240" icon="users" color="blue" trend="+5.2%" :trend-up="true" desc="dari bulan lalu" />
```
Colors: `primary`, `blue`, `green`, `yellow`, `red`, `purple`

---

## 🎨 Badges

### `<x-badges.badge>`
```blade
<x-badges.badge color="green">Aktif</x-badges.badge>
<x-badges.badge color="red" :dot="true">Nonaktif</x-badges.badge>
<x-badges.badge color="blue" icon="check">Terverifikasi</x-badges.badge>
<x-badges.badge color="gray" :outline="true" rounded="md">Draft</x-badges.badge>
```
Props: `color`, `size` (sm/md/lg), `rounded` (full/md/sm), `dot`, `icon`, `outline`

---

## 🔘 Buttons

### `<x-buttons.button>`
```blade
<x-buttons.button>Primary</x-buttons.button>
<x-buttons.button variant="secondary" icon="download">Export</x-buttons.button>
<x-buttons.button variant="ghost" size="sm">Batal</x-buttons.button>
<x-buttons.button variant="danger" icon="trash-2">Hapus</x-buttons.button>
<x-buttons.button :loading="true">Memproses...</x-buttons.button>
<x-buttons.button href="/url">Link Button</x-buttons.button>
```
Variants: `primary`, `secondary`, `ghost`, `danger`, `success`, `warning`, `outline`
Sizes: `xs`, `sm`, `md`, `lg`, `xl`

---

## 📋 Forms

```blade
{{-- Input --}}
<x-forms.input label="Nama" name="name" icon="user" wire:model="name" required />
<x-forms.input label="Email" type="email" icon="mail" :error="$errors->first('email')" />

{{-- Select --}}
<x-forms.select label="Kelas" name="classroom_id" :options="$classrooms" wire:model="classroom_id" />

{{-- Textarea --}}
<x-forms.textarea label="Catatan" name="notes" rows="4" :maxlength="500" wire:model="notes" />

{{-- Search --}}
<x-forms.search placeholder="Cari..." wire:model.live.debounce.300ms="search" loading="search" shortcut="⌘K" />

{{-- Checkbox --}}
<x-forms.checkbox label="Aktifkan notifikasi" name="notify" wire:model="notify" />

{{-- Toggle --}}
<x-forms.toggle label="Status Aktif" name="is_active" wire:model.live="is_active" />
<x-forms.toggle label="Mode Maintenance" color="danger" wire:model="maintenance" />

{{-- Radio Group --}}
<x-forms.radio-group label="Jenis Kelamin" name="gender"
    :options="['L'=>'Laki-laki','P'=>'Perempuan']" :inline="true" wire:model="gender" />

{{-- Form Section --}}
<x-forms.section title="Data Pribadi" icon="user" :columns="2">
    <x-forms.input label="Nama" name="name" />
    <x-forms.input label="NIS" name="nis" />
</x-forms.section>
```

---

## 📊 Tables

```blade
<x-tables.table :striped="true">
    <x-slot name="toolbar">
        <x-forms.search wire:model.live.debounce.300ms="search" />
        <x-buttons.button icon="plus" size="sm">Tambah</x-buttons.button>
    </x-slot>
    <x-slot name="head">
        <x-tables.th>Nama</x-tables.th>
        <x-tables.th :sortable="true" sorted="asc">NIS</x-tables.th>
        <x-tables.th align="center">Status</x-tables.th>
        <x-tables.th align="right">Aksi</x-tables.th>
    </x-slot>

    @forelse($students as $student)
        <x-tables.tr>
            <x-tables.td>{{ $student->name }}</x-tables.td>
            <x-tables.td :mono="true">{{ $student->nis }}</x-tables.td>
            <x-tables.td align="center">
                <x-badges.badge :color="$student->is_active ? 'green' : 'gray'" :dot="true">
                    {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                </x-badges.badge>
            </x-tables.td>
            <x-tables.td align="right">
                <x-ui.dropdown>
                    <x-slot name="trigger">
                        <x-buttons.button variant="ghost" size="xs" icon="ellipsis-vertical" />
                    </x-slot>
                    <x-ui.dropdown-item icon="pencil" href="/edit/{{ $student->id }}">Edit</x-ui.dropdown-item>
                    <x-ui.dropdown-item icon="trash-2" color="danger" wire:click="delete({{ $student->id }})">Hapus</x-ui.dropdown-item>
                </x-ui.dropdown>
            </x-tables.td>
        </x-tables.tr>
    @empty
        <x-tables.empty-row :colspan="4" icon="users" message="Belum ada siswa." />
    @endforelse

    <x-slot name="pagination">{{ $students->links() }}</x-slot>
</x-tables.table>
```

---

## 💬 Modals

```blade
{{-- Custom Alpine modal --}}
<x-modals.modal wire:model="showModal" title="Edit Pengajar" icon="user-pen" width="md">
    <x-forms.select label="Guru" name="teacher_id" :options="$teachers" wire:model="teacher_id" />
    <x-slot name="footer">
        <x-buttons.button variant="secondary" @click="show = false">Batal</x-buttons.button>
        <x-buttons.button wire:click="save" icon="save">Simpan</x-buttons.button>
    </x-slot>
</x-modals.modal>

{{-- Confirm dialog --}}
<x-modals.confirm wire:model="confirmDelete" title="Hapus Data?" type="danger"
    message="Tindakan ini tidak bisa dibatalkan." confirm-action="deleteRecord" />
```
Modal widths: `sm`, `md`, `lg`, `xl`, `2xl`, `full`
Confirm types: `danger`, `warning`, `info`, `success`

---

## 🧩 UI Utilities

```blade
{{-- Avatar --}}
<x-ui.avatar name="Ahmad Syauqi" size="md" />
<x-ui.avatar name="Siti" size="lg" :ring="true" />
<x-ui.avatar src="/storage/1.jpg" name="Budi" />
<x-ui.avatar-group :users="$teachers" :max="4" size="sm" />

{{-- Alert --}}
<x-ui.alert type="warning" title="Perhatian!" :dismissible="true">Pesan peringatan.</x-ui.alert>
<x-ui.alert type="success">Data disimpan.</x-ui.alert>

{{-- Tooltip --}}
<x-ui.tooltip text="Klik untuk menghapus" position="top">
    <x-buttons.button variant="danger" size="sm">Hapus</x-buttons.button>
</x-ui.tooltip>

{{-- Skeleton --}}
<x-ui.skeleton class="h-4 w-48 mb-2" />
<x-ui.skeleton class="h-24 w-full rounded-xl" />

{{-- Dropdown --}}
<x-ui.dropdown align="right" width="48">
    <x-slot name="trigger">
        <x-buttons.button variant="secondary" icon-trailing="chevron-down">Menu</x-buttons.button>
    </x-slot>
    <x-ui.dropdown-item icon="pencil">Edit</x-ui.dropdown-item>
    <x-ui.divider />
    <x-ui.dropdown-item icon="trash-2" color="danger">Hapus</x-ui.dropdown-item>
</x-ui.dropdown>

{{-- Empty State --}}
<x-ui.empty-state icon="inbox" title="Belum ada data" description="Tidak ada jadwal yang dibuat.">
    <x-slot name="action">
        <x-buttons.button icon="plus">Buat Jadwal</x-buttons.button>
    </x-slot>
</x-ui.empty-state>
```

---

## 🎨 Global CSS Classes

| Class | Kegunaan |
|---|---|
| `.glass` | Frosted-glass panel (backdrop-blur) |
| `.ui-card` | Base card styles |
| `.ui-input` | Base input styles |
| `.ui-btn` | Base button |
| `.ui-btn-primary/secondary/ghost/danger` | Button variants |
| `.sortable-ghost` | Drag ghost placeholder |
| `.sortable-drag` | Active drag element |
| `.ghost-board` | Kanban drop target |

---

## 📁 Struktur Folder

```
resources/views/components/
├── badges/
│   └── badge.blade.php
├── buttons/
│   └── button.blade.php
├── cards/
│   ├── card.blade.php
│   └── stat.blade.php
├── forms/
│   ├── input.blade.php
│   ├── select.blade.php
│   ├── textarea.blade.php
│   ├── search.blade.php
│   ├── checkbox.blade.php
│   ├── toggle.blade.php
│   ├── radio-group.blade.php
│   └── section.blade.php
├── modals/
│   ├── modal.blade.php
│   └── confirm.blade.php
├── tables/
│   ├── table.blade.php
│   ├── th.blade.php
│   ├── td.blade.php
│   ├── tr.blade.php
│   └── empty-row.blade.php
└── ui/
    ├── alert.blade.php
    ├── avatar.blade.php
    ├── avatar-group.blade.php
    ├── badge.blade.php        ← alias ke badges/badge
    ├── card.blade.php         ← alias ke cards/card
    ├── divider.blade.php
    ├── dropdown.blade.php
    ├── dropdown-item.blade.php
    ├── empty-state.blade.php
    ├── page-header.blade.php
    ├── skeleton.blade.php
    ├── tabs.blade.php
    └── tooltip.blade.php
```
