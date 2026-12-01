<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0c0e12">
<title><?= html_escape(isset($title) ? $title : site('name')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
        boxShadow: {
          panel: '0 18px 45px rgba(0,0,0,.28)',
          glow: '0 0 0 1px rgba(229,37,42,.35), 0 12px 30px rgba(229,37,42,.18)'
        }
      }
    }
  }
</script>
<style>
  html { background: #0c0e12; }
  body { background: #0c0e12; }
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-track { background: #111317; }
  ::-webkit-scrollbar-thumb { background: #282b32; border-radius: 9999px; }
  ::-webkit-scrollbar-thumb:hover { background: #22252b; }
  kbd { font-family: Inter, ui-sans-serif, system-ui; }
  /* pagination bawaan CodeIgniter */
  ul.pagination { display: flex; flex-wrap: wrap; gap: 6px; list-style: none; padding: 0; margin: 0; justify-content: center; }
  ul.pagination .page-link { display: inline-grid; min-width: 32px; height: 32px; place-items: center; padding: 0 10px; border-radius: 8px; border: 1px solid #282b32; background: #1a1c20; color: #cbd5e1; font-size: 12px; font-weight: 700; text-decoration: none; }
  ul.pagination a.page-link:hover { background: #22252b; color: #fff; }
  ul.pagination .active .page-link { background: #e5252a; border-color: #e5252a; color: #fff; }
</style>
</head>
<body class="min-h-screen bg-[#0c0e12] text-slate-200 antialiased">
