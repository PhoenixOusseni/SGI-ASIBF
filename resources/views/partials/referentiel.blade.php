<datalist id="sections">
    @foreach ($sections as $section)
        <option value="{{ $section->ref_sect }}">{{ $section->lib_sect }}</option>
    @endforeach
</datalist>
<datalist id="agents">
    @foreach ($agents as $agent)
        <option value="{{ $agent->matri_emp }}">{{ trim($agent->nom_emp.' '.$agent->prenom_emp) }}</option>
    @endforeach
</datalist>
<datalist id="destinations-fb">
    @foreach (['CHANTIER', 'DOTATION', 'EQUIPE', 'VEHICULE', 'FRAIS'] as $destination)
        <option value="{{ $destination }}"></option>
    @endforeach
</datalist>
