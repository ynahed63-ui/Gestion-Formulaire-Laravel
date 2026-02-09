<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="/students" class="p-4 border rounded" style="max-width: 500px; margin: auto;">
    @csrf

    <div class="mb-3">
        <input type="text" name="nom" placeholder="Nom" 
               class="form-control @error('nom') is-invalid @enderror" 
               value="{{ old('nom') }}">
        @error('nom')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <input type="text" name="prenom" placeholder="Prénom" 
               class="form-control @error('prenom') is-invalid @enderror" 
               value="{{ old('prenom') }}">
        @error('prenom')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <input type="email" name="email" placeholder="Email" 
               class="form-control @error('email') is-invalid @enderror" 
               value="{{ old('email') }}">
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <input type="password" name="password" placeholder="Mot de passe" 
               class="form-control @error('password') is-invalid @enderror">
        @error('password')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe" 
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Bac :</label><br>
        <div class="form-check form-check-inline">
            <input class="form-check-input @error('bac') is-invalid @enderror" 
                   type="radio" name="bac" value="marocain" 
                   {{ old('bac') == 'marocain' ? 'checked' : '' }}>
            <label class="form-check-label">Marocain</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input @error('bac') is-invalid @enderror" 
                   type="radio" name="bac" value="international" 
                   {{ old('bac') == 'international' ? 'checked' : '' }}>
            <label class="form-check-label">International</label>
        </div>
        @error('bac')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <select name="filiere" class="form-select @error('filiere') is-invalid @enderror">
            <option value="">-- Filière --</option>
            <option value="SMI" {{ old('filiere') == 'SMI' ? 'selected' : '' }}>SMI</option>
            <option value="SMA" {{ old('filiere') == 'SMA' ? 'selected' : '' }}>SMA</option>
            <option value="SEG" {{ old('filiere') == 'SEG' ? 'selected' : '' }}>SEG</option>
            <option value="PC" {{ old('filiere') == 'PC' ? 'selected' : '' }}>PC</option>
        </select>
        @error('filiere')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Envoyer</button>
</form>
</body>
</html>
