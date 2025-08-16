import React, { useState } from 'react';
import { View, TextInput, Button, Alert, StyleSheet, Text } from 'react-native';
import * as DocumentPicker from 'expo-document-picker';
import clientApi from '../services/api';

export default function NouveauMessage() {
  const [sujet, setSujet] = useState('');
  const [recepteurId, setRecepteurId] = useState('');
  const [contenu, setContenu] = useState('');
  const [fichier, setFichier] = useState(null);

  const choisirFichier = async () => {
    const r = await DocumentPicker.getDocumentAsync({ copyToCacheDirectory: true });
    if (r.type === 'success') setFichier(r);
  };

  const envoyer = async () => {
    try {
      const form = new FormData();
      form.append('sujet', sujet);
      form.append('contenu', contenu);
      form.append('recepteur_id', recepteurId);

      if (fichier) {
        form.append('fichier_joint', {
          uri: fichier.assets ? fichier.assets[0].uri : fichier.uri,
          name: (fichier.name) || 'piece_jointe',
          type: 'application/octet-stream',
        });
      }

      await clientApi.post('/messages', form, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });

      Alert.alert(' Le message est envoyé');
      setSujet(''); setContenu(''); setRecepteurId(''); setFichier(null);
    } catch (e) {
      Alert.alert("Impossible d'envoyer le message");
    }
  };

  return (
    <View style={styles.conteneur}>
      <Text style={styles.titre}>Vous avez un nouveau message</Text>
      <TextInput style={styles.champ} placeholder="Identifiant du récepteur" value={recepteurId} onChangeText={setRecepteurId} keyboardType="numeric" />
      <TextInput style={styles.champ} placeholder="Sujet" value={sujet} onChangeText={setSujet} />
      <TextInput style={[styles.champ, { height: 120 }]} placeholder="Contenu" value={contenu} onChangeText={setContenu} multiline />
      <Button title={fichier ? 'Changer la pièce jointe' : 'Ajouter une pièce jointe'} onPress={choisirFichier} />
      {fichier && <Text style={{ marginVertical: 8 }}>Fichier : {fichier.name || 'sélectionné'}</Text>}
      <Button title="Envoyer" onPress={envoyer} />
    </View>
  );
}

const styles = StyleSheet.create({
  conteneur: { flex: 1, padding: 16 },
  titre: { fontSize: 20, fontWeight: '700', marginBottom: 12 },
  champ: { borderWidth: 1, borderColor: '#ccc', borderRadius: 8, padding: 12, marginBottom: 12 },
});
