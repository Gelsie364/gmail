import React, { useContext, useState } from 'react';
import { View, Text, TextInput, Button, Alert, StyleSheet, ScrollView } from 'react-native';
import { ContexteAuth } from 'contexte/Authentificationcontexte';

export default function Inscription() {
  const { inscription } = useContext(ContexteAuth);
  const [nom, setNom] = useState('');
  const [prenom, setPrenom] = useState('');
  const [dateDeNaissance, setDateDeNaissance] = useState('2005-11-01');
  const [numeroTelephone, setNumeroTelephone] = useState('');
  const [email, setEmail] = useState('');
  const [motDePasse, setMotDePasse] = useState('');

  const onInscription = async () => {
    try {
      await inscription({
        nom,
        prenom,
        date_de_naissance: dateDeNaissance,
        numero_telephone: numeroTelephone,
        email,
        mot_de_passe: motDePasse,
      });
    } catch (e) {
      Alert.alert('Il y a une erreur', 'Il est impossible de créer le compte.');
    }
  };

  return (
    <ScrollView contentContainerStyle={styles.conteneur}>
      <Text style={styles.titre}>Inscription</Text>
      <TextInput style={styles.champ} placeholder="Nom" value={nom} onChangeText={setNom} />
      <TextInput style={styles.champ} placeholder="Prénom" value={prenom} onChangeText={setPrenom} />
      <TextInput style={styles.champ} placeholder="Date de naissance (YYYY-MM-DD)" value={dateDeNaissance} onChangeText={setDateDeNaissance} />
      <TextInput style={styles.champ} placeholder="Numéro de téléphone" value={numeroTelephone} onChangeText={setNumeroTelephone} />
      <TextInput style={styles.champ} placeholder="Email" autoCapitalize="none" value={email} onChangeText={setEmail} />
      <TextInput style={styles.champ} placeholder="Mot de passe" secureTextEntry value={motDePasse} onChangeText={setMotDePasse} />
      <Button title="Créer le compte" onPress={onInscription} />
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  conteneur: { padding: 16 },
  titre: { fontSize: 22, fontWeight: '700', marginBottom: 16, textAlign: 'center' },
  champ: { borderWidth: 1, borderColor: '#ccc', borderRadius: 8, padding: 12, marginBottom: 12 },
});
