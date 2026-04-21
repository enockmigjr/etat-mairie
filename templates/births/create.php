<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-baby"></i> Nouvel Acte de Naissance</h2>
        <a href="/births" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
    <div class="card-body">
        <form method="POST" action="/births">
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

            <!-- Arrondissement -->
            <div class="form-section">
                <div class="form-section-title"><i class="fas fa-map-marker-alt"></i> Arrondissement</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="arrondissement_id">Arrondissement *</label>
                        <select name="arrondissement_id" id="arrondissement_id" class="form-control" required>
                            <?php foreach ($arrondissements as $a): ?>
                            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="declaration_date">Date de déclaration</label>
                        <input type="date" name="declaration_date" id="declaration_date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
            </div>

            <!-- Informations de naissance -->
            <div class="form-section">
                <div class="form-section-title"><i class="fas fa-baby"></i> Informations de la naissance</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="birth_date">Date de naissance *</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="birth_time">Heure de naissance</label>
                        <input type="time" name="birth_time" id="birth_time" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="birth_place">Lieu de naissance *</label>
                        <input type="text" name="birth_place" id="birth_place" class="form-control" required placeholder="Ex: CHU de Cotonou">
                    </div>
                    <div class="form-group">
                        <label for="birth_mode">Mode</label>
                        <select name="birth_mode" id="birth_mode" class="form-control">
                            <option value="declaration">Déclaration</option>
                            <option value="transcription">Transcription</option>
                            <option value="reconstitution">Reconstitution</option>
                            <option value="correction">Correction</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Enfant -->
            <div class="form-section">
                <div class="form-section-title"><i class="fas fa-child"></i> Enfant</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="child_last_name">Nom *</label>
                        <input type="text" name="child_last_name" id="child_last_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="child_first_names">Prénoms *</label>
                        <input type="text" name="child_first_names" id="child_first_names" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="child_sex">Sexe *</label>
                        <select name="child_sex" id="child_sex" class="form-control" required>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="child_nationality">Nationalité</label>
                        <input type="text" name="child_nationality" id="child_nationality" class="form-control" value="Béninoise">
                    </div>
                </div>
            </div>

            <!-- Père -->
            <div class="form-section">
                <div class="form-section-title"><i class="fas fa-male"></i> Père</div>
                <div class="form-grid">
                    <div class="form-group"><label>Nom</label><input type="text" name="father_last_name" class="form-control"></div>
                    <div class="form-group"><label>Prénoms</label><input type="text" name="father_first_names" class="form-control"></div>
                    <div class="form-group"><label>Profession</label><input type="text" name="father_profession" class="form-control"></div>
                    <div class="form-group"><label>Domicile</label><input type="text" name="father_domicile" class="form-control"></div>
                    <div class="form-group"><label>Nationalité</label><input type="text" name="father_nationality" class="form-control" value="Béninoise"></div>
                </div>
            </div>

            <!-- Mère -->
            <div class="form-section">
                <div class="form-section-title"><i class="fas fa-female"></i> Mère</div>
                <div class="form-grid">
                    <div class="form-group"><label>Nom</label><input type="text" name="mother_last_name" class="form-control"></div>
                    <div class="form-group"><label>Prénoms</label><input type="text" name="mother_first_names" class="form-control"></div>
                    <div class="form-group"><label>Profession</label><input type="text" name="mother_profession" class="form-control"></div>
                    <div class="form-group"><label>Domicile</label><input type="text" name="mother_domicile" class="form-control"></div>
                    <div class="form-group"><label>Nationalité</label><input type="text" name="mother_nationality" class="form-control" value="Béninoise"></div>
                </div>
            </div>

            <!-- Déclarant -->
            <div class="form-section">
                <div class="form-section-title"><i class="fas fa-user-tie"></i> Déclarant</div>
                <div class="form-grid">
                    <div class="form-group"><label>Nom</label><input type="text" name="declarant_last_name" class="form-control"></div>
                    <div class="form-group"><label>Prénoms</label><input type="text" name="declarant_first_names" class="form-control"></div>
                    <div class="form-group"><label>Profession</label><input type="text" name="declarant_profession" class="form-control"></div>
                    <div class="form-group"><label>Domicile</label><input type="text" name="declarant_domicile" class="form-control"></div>
                </div>
            </div>

            <!-- Remarques -->
            <div class="form-group">
                <label for="remarks">Remarques</label>
                <textarea name="remarks" id="remarks" class="form-control" rows="3"></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Enregistrer l'acte</button>
                <a href="/births" class="btn btn-outline btn-lg">Annuler</a>
            </div>
        </form>
    </div>
</div>
