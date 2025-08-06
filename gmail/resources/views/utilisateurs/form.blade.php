<div class="mb-3">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror" 
           value="{{ old('nom', $utilisateur->nom ?? '') }}" required>
    @error('nom')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" class="form-control @error('prenom') is-invalid @enderror" 
           value="{{ old('prenom', $utilisateur->prenom ?? '') }}" required>
    @error('prenom')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="date_de_naissance">Date de naissance</label>
    <input type="date" id="date_de_naissance" name="date_de_naissance" 
           class="form-control @error('date_de_naissance') is-invalid @enderror" 
           value="{{ old('date_de_naissance', $utilisateur->date_de_naissance ?? '') }}" required>
    @error('date_de_naissance')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="numero_telephone">Numéro de téléphone</label>
    <input type="text" id="numero_telephone" name="numero_telephone" 
           class="form-control @error('numero_telephone') is-invalid @enderror" 
           value="{{ old('numero_telephone', $utilisateur->numero_telephone ?? '') }}" required>
    @error('numero_telephone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" 
           value="{{ old('email', $utilisateur->email ?? '') }}" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="mot_de_passe">mot_de_passe</label>
    <input type="mot_de_passe" id="mot_de_passe" name="mot_de_passe" class="form-control @error('mot_de_passe') is-invalid @enderror" 
           value="{{ old('mot_de_passe', $utilisateur->mot_de_passe ?? '') }}" required>
    @error('mot_de_passe')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
