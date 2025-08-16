import React, { useContext, useState } from 'react';
import { View, Text, TextInput, Button, Alert, StyleSheet } from 'react-native';
import { ContexteAuth } from 'contexte/Authentificationcontexte';

export default function Connexion({ navigation }) {
  const { connexion } = useContext(ContexteAuth);
  const [email, setEmail] = useState('');
  const [motDePasse, setMotDePasse] = useState('');

  const onConnexion = async () => {
    try {
      await connexion({ email, mot_de_passe: motDePasse });
    } catch (e) {
      Alert.alert('Il y a une erreur', " L'identifiant est incorrect");
    }
  };

  return (
    <View style={styles.conteneur}>
      <Text style={styles.titre}>Connexion</Text>
      <TextInput style={styles.champ} placeholder="Email" value={email} onChangeText={setEmail} autoCapitalize="none" />
      <TextInput style={styles.champ} placeholder="Mot de passe" secureTextEntry value={motDePasse} onChangeText={setMotDePasse} />
      <Button title="Se connecter" onPress={onConnexion} />
      <View style={{ height: 10 }} />
      <Button title="vous voulez créer un compte?" onPress={() => navigation.navigate('Veuillez vous inscrire')} />
    </View>
  );
}

const styles = StyleSheet.create({
  conteneur: { flex: 1, justifyContent: 'center', padding: 16 },
  titre: { fontSize: 22, fontWeight: '700', marginBottom: 16, textAlign: 'center' },
  champ: { borderWidth: 1, borderColor: '#ccc', borderRadius: 8, padding: 12, marginBottom: 12 },
});
