import React, { createContext, useEffect, useState } from 'react';
import AsyncStorage from '@react-native-async-storage/async-storage';
import clientApi from '../services/api';

export const ContexteAuth = createContext();

export default function AuthentificationFournisseur({ children }) {
  const [utilisateur, setUtilisateur] = useState(null);
  const [chargement, setChargement] = useState(true);

  useEffect(() => {
    (async () => {
      const jeton = await AsyncStorage.getItem('jeton_acces');
      const profil = await AsyncStorage.getItem('profil_utilisateur');
      if (jeton && profil) setUtilisateur(JSON.parse(profil));
      setChargement(false);
    })();
  }, []);

  const connexion = async ({ email, mot_de_passe }) => {
    const r = await clientApi.post('/connexion', { email, mot_de_passe });
    await AsyncStorage.setItem('jeton_acces', r.data.token);
    const profil = { email };
    await AsyncStorage.setItem('profil_utilisateur', JSON.stringify(profil));
    setUtilisateur(profil);
  };

  const inscription = async (donnees) => {
    await clientApi.post('/inscription', donnees);
    await connexion({ email: donnees.email, mot_de_passe: donnees.mot_de_passe });
  };

  const deconnexion = async () => {
    await AsyncStorage.multiRemove(['jeton_acces', 'profil_utilisateur']);
    setUtilisateur(null);
  };

  return (
    <ContexteAuth.Provider value={{ utilisateur, chargement, connexion, inscription, deconnexion }}>
      {children}
    </ContexteAuth.Provider>
  );
}
