<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Fuente Inter -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Inter', sans-serif; }
.kanban-scroll::-webkit-scrollbar { height: 8px; width: 6px; }
.kanban-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
.kanban-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
.kanban-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
.drag-over { background-color: #eff6ff !important; border: 1.5px dashed #007ACC !important; }
</style>
<script>
tailwind.config = {
    theme: {
    extend: {
        colors: {
        brand: {
            50: '#eff6ff',
            100: '#dbeafe',
            500: '#007ACC', // Azul principal estilo VS Code / Word
            600: '#0062A3',
            700: '#004B7C',
            accent: '#0EA5E9', // Azul cian para ".Online"
        }
        }
    }
    }
}
</script>