<div class="flex gap-2 overflow-x-auto pb-1">
    <a href="{{ route('parametres.edit') }}" class="shrink-0 rounded-[5px] px-3 py-1.5 text-xs font-semibold {{ request()->routeIs('parametres.*') ? 'bg-moss-900 text-white' : 'bg-white text-moss-800 ring-1 ring-[#dee2e6] hover:bg-moss-50' }}">Société</a>
    <a href="{{ route('utilisateurs.index') }}" class="shrink-0 rounded-[5px] px-3 py-1.5 text-xs font-semibold {{ request()->routeIs('utilisateurs.*') ? 'bg-moss-900 text-white' : 'bg-white text-moss-800 ring-1 ring-[#dee2e6] hover:bg-moss-50' }}">Utilisateurs</a>
</div>
