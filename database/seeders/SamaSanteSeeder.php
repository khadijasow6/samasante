<?php

namespace Database\Seeders;

use App\Models\Organisme;
use App\Models\Prestation;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Database\Seeder;

class SamaSanteSeeder extends Seeder
{
    public function run(): void
    {
        // Spécialités
        $specialites = [];
        foreach (['Médecine générale', 'Pédiatrie', 'Gynécologie', 'Cardiologie', 'Urgences'] as $libelle) {
            $specialites[$libelle] = Specialite::firstOrCreate(['libelle' => $libelle]);
        }

        // Organismes (IPM et assurances)
        Organisme::firstOrCreate(
            ['nom' => 'IPM Municipale'],
            ['type' => 'ipm', 'taux_prise_en_charge' => 80, 'actif' => true]
        );
        Organisme::firstOrCreate(
            ['nom' => 'Assurance Santé'],
            ['type' => 'assurance', 'taux_prise_en_charge' => 70, 'actif' => true]
        );

        // Prestations (tarifs en FCFA)
        $prestations = [
            ['Consultation générale', 5000, 'Médecine générale'],
            ['Consultation spécialisée', 10000, null],
            ['Téléconsultation', 5000, 'Médecine générale'],
            ['Consultation pédiatrique', 7000, 'Pédiatrie'],
            ['Soins d\'urgence', 15000, 'Urgences'],
        ];
        foreach ($prestations as [$libelle, $tarif, $spec]) {
            Prestation::firstOrCreate(
                ['libelle' => $libelle],
                [
                    'tarif' => $tarif,
                    'specialite_id' => $spec ? $specialites[$spec]->id : null,
                    'actif' => true,
                ]
            );
        }

        // Comptes de démonstration (mots de passe à changer ensuite)
        User::firstOrCreate(
            ['email' => 'admin@samasante.sn'],
            [
                'name' => 'Admin', 'prenom' => 'SamaSanté', 'password' => 'Admin@2026',
                'role' => 'administrateur', 'actif' => true, 'valide' => true,
            ]
        );
        User::firstOrCreate(
            ['email' => 'secretaire@samasante.sn'],
            [
                'name' => 'Diop', 'prenom' => 'Awa', 'password' => 'Secretaire@2026',
                'telephone' => '770000001', 'role' => 'secretaire', 'actif' => true, 'valide' => true,
            ]
        );
        User::firstOrCreate(
            ['email' => 'medecin@samasante.sn'],
            [
                'name' => 'Ndiaye', 'prenom' => 'Moussa', 'password' => 'Medecin@2026',
                'telephone' => '770000002', 'role' => 'medecin', 'actif' => true, 'valide' => true,
                'numero_licence' => 'SN-0001',
                'specialite_id' => $specialites['Médecine générale']->id,
            ]
        );
    }
}