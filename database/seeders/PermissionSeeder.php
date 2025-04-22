<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            "list-utilisateur",
            "ajouter-utilisateur",
            "modifier-utilisateur",
            "supprimer-utilisateur",
            "list-role",
            "ajouter-role",
            "modifier-role",
            "supprimer-role",
            "list-formation",
            "ajouter-formation",
            "modifier-formation",
            "supprimer-formation",
            "list-plannings",
            "ajouter-plannings",
            "modifier-plannings",
            "supprimer-plannings",
             "list-catalogue",
            "ajouter-catalogue",
            "modifier-catalogue",
            "supprimer-catalogue",
            "liste-inscrits",
            'Gestion des utilisateur',
            'Gestion des rôles',
            'Afficher le Feedbacks',
            'voir les utilisateurs',
            'Afficher-formulaire',

        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]); 
        }
    }
}
