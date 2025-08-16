import React, { useContext } from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import Authentificationcontexte, { ContexteAuth } from 'src/contexte/Authentificationcontexte';

import Connexion from './src/ecrans/Connexion';
import Inscription from './src/ecrans/Inscription';
import BoitedEnvoi from './src/ecrans/BoitedEnvoi';
import BoiteDeReception from './src/ecrans/BoiteDeReception';
import NouveauMessage from './src/ecrans/NouveauMessage';
import { Button } from 'react-native';

const Stack = createNativeStackNavigator();
const Tabs = createBottomTabNavigator();

function Onglets() {
  const { deconnexion } = useContext(ContexteAuth);
  return (
    <Tabs.Navigator screenOptions={{ headerRight: () => <Button title="Quitter" onPress={deconnexion} /> }}>
      <Tabs.Screen name="Réception" component={BoiteDeReception} />
      <Tabs.Screen name="Envoyés" component={BoitedEnvoi} />
      <Tabs.Screen name="Nouveau" component={NouveauMessage} />
    </Tabs.Navigator>
  );
}

function Racine() {
  const { utilisateur, chargement } = useContext(ContexteAuth);
  if (chargement) return null;
  return (
    <Stack.Navigator>
      {utilisateur ? (
        <Stack.Screen name="Messagerie" component={Onglets} options={{ headerShown: false }} />
      ) : (
        <>
          <Stack.Screen name="Connexion" component={Connexion} options={{ headerShown: false }} />
          <Stack.Screen name="Inscription" component={Inscription} options={{ headerShown: false }} />
        </>
      )}
    </Stack.Navigator>
  );
}

export default function App() {
  return (
    <Authentificationcontexte>
      <NavigationContainer>
        <Racine />
      </NavigationContainer>
    </Authentificationcontexte>
  );
}
