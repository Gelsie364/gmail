<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //Diriger vers la page de login
    public function login()
    {
        return view('auth.login');
    }

    //Fonction qui fait le login
    public function doLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required|string',
        ]);

        $user = Utilisateur::where('email', $request->email)
            ->where('mot_de_passe', $request->mot_de_passe)
            ->first();

        if ($user) {
            session(['utilisateur_id' => $user->id]);
            return redirect()->route('messages.index');
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect']);
    }

    //Fonction qui fait la deconnexion
    public function logout()
    {
        session()->forget('utilisateur_id');
        return redirect()->route('login');
    }

    // Diriger vers la page de changement de mot de passe
    public function showChangePasswordForm()
    {
        return view('auth.change_password');
    }

    // Fonction qui fait le changement de mot de passe
    public function changePassword(Request $request)
    {
        $request->validate([
            'mot_de_passe_actuel' => 'required|string',
            'nouveau_mot_de_passe' => 'required|string|min:6|confirmed',
        ]);

        $user = Utilisateur::find(session('utilisateur_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        // Vérifier mot de passe actuel
        if ($request->mot_de_passe_actuel !== $user->mot_de_passe) {
            return back()->withErrors(['mot_de_passe_actuel' => 'Le mot de passe actuel est incorrect']);
        }

        // Mettre à jour le mot de passe
        $user->mot_de_passe = $request->nouveau_mot_de_passe;
        $user->save();

        return redirect()->route('messages.index')->with('success', 'Mot de passe modifié avec succès');
    }

    // Afficher le formulaire "Mot de passe oublié"
    public function showForgotPasswordForm()
    {
        return view('auth.forgot_password');
    }

    // Traiter la demande de réinitialisation (simple)
    public function sendResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:utilisateurs,email',
        ]);

        // Trouver l'utilisateur
        $user = Utilisateur::where('email', $request->email)->first();

        // Stocker l'id dans la session pour simuler un lien sécurisé
        session(['reset_user_id' => $user->id]);

        return redirect()->route('resetPasswordForm')->with('success', 'Veuillez entrer un nouveau mot de passe.');
    }

    // Afficher le formulaire de réinitialisation
    public function showResetPasswordForm()
    {
        if (!session()->has('reset_user_id')) {
            return redirect()->route('forgotPasswordForm')->withErrors('Session expirée. Veuillez recommencer.');
        }
        return view('auth.reset_password');
    }

    // Traiter la réinitialisation du mot de passe
    public function resetPassword(Request $request)
    {
        $request->validate([
            'nouveau_mot_de_passe' => 'required|string|min:6|confirmed',
        ]);

        if (!session()->has('reset_user_id')) {
            return redirect()->route('forgotPasswordForm')->withErrors('Session expirée. Veuillez recommencer.');
        }

        $user = Utilisateur::find(session('reset_user_id'));
        if (!$user) {
            return redirect()->route('forgotPasswordForm')->withErrors('Utilisateur non trouvé.');
        }

        $user->mot_de_passe = $request->nouveau_mot_de_passe;
        $user->save();

        // Nettoyer la session
        session()->forget('reset_user_id');

        return redirect()->route('login')->with('success', 'Mot de passe réinitialisé avec succès. Vous pouvez maintenant vous connecter.');
    }
}
