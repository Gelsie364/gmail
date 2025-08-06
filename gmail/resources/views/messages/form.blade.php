<div class="mb-3">
    <label for="sujet">Sujet</label>
    <input type="text" name="sujet" class="form-control" required value="{{ old('sujet', $message->sujet ?? '') }}">
</div>

<div class="mb-3">
    <label for="type">Type de message</label>
    <select name="type" class="form-select" required>
        <option value="">-- Sélectionner --</option>
        <option value="texte" {{ old('type', $message->type ?? '') == 'texte' ? 'selected' : '' }}>Texte</option>
        <option value="audio" {{ old('type', $message->type ?? '') == 'audio' ? 'selected' : '' }}>Audio</option>
        <option value="image" {{ old('type', $message->type ?? '') == 'image' ? 'selected' : '' }}>Image</option>
    </select>
</div>

<div class="mb-3">
    <label for="contenu">Contenu</label>
    <textarea name="contenu" class="form-control" rows="3" required>{{ old('contenu', $message->contenu ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="statut">Statut</label>
    <select name="statut" class="form-select" required>
        <option value="">-- Sélectionner --</option>
        <option value="envoye" {{ old('statut', $message->statut ?? '') == 'envoye' ? 'selected' : '' }}>Envoyé</option>
        <option value="brouillon" {{ old('statut', $message->statut ?? '') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
        <option value="archive" {{ old('statut', $message->statut ?? '') == 'archive' ? 'selected' : '' }}>Archivé</option>
    </select>
</div>

<div class="mb-3">
    <label for="dateEnvoie">Date d'envoi</label>
    <input type="datetime-local" name="dateEnvoie" class="form-control"
           value="{{ old('dateEnvoie', isset($message->dateEnvoie) ? \Carbon\Carbon::parse($message->dateEnvoie)->format('Y-m-d\TH:i') : '') }}">
</div>

<div class="mb-3">
    <label for="expediteur_id">Expéditeur</label>
    <select name="expediteur_id" class="form-select" required>
        <option value="">-- Sélectionner un utilisateur --</option>
        @foreach($utilisateurs as $utilisateur)
            <option value="{{ $utilisateur->id }}" {{ old('expediteur_id', $message->expediteur_id ?? '') == $utilisateur->id ? 'selected' : '' }}>
                {{ $utilisateur->prenom }} {{ $utilisateur->nom }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="destinataires[]">Destinataires</label>
    <select name="destinataires[]" class="form-select" multiple required>
        @foreach($utilisateurs as $utilisateur)
            <option value="{{ $utilisateur->id }}"
                {{ (collect(old('destinataires', $message->destinataires->pluck('id') ?? []))->contains($utilisateur->id)) ? 'selected' : '' }}>
                {{ $utilisateur->prenom }} {{ $utilisateur->nom }}
            </option>
        @endforeach
    </select>
    <small class="text-muted">Utilisez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs destinataires.</small>
</div>
