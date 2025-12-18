import React from 'react';
import { View, StyleSheet, TouchableOpacity } from 'react-native';
import COLORS from '../../constants/colors';

const Card = ({
  children,
  style,
  onPress,
  variant = 'default',
  padding = 16,
}) => {
  const Container = onPress ? TouchableOpacity : View;

  const getCardStyle = () => {
    const styles = [cardStyles.base];

    switch (variant) {
      case 'default':
        styles.push(cardStyles.default);
        break;
      case 'outlined':
        styles.push(cardStyles.outlined);
        break;
      case 'elevated':
        styles.push(cardStyles.elevated);
        break;
    }

    return styles;
  };

  return (
    <Container
      style={[...getCardStyle(), { padding }, style]}
      onPress={onPress}
      activeOpacity={onPress ? 0.7 : 1}
    >
      {children}
    </Container>
  );
};

const cardStyles = StyleSheet.create({
  base: {
    borderRadius: 12,
    marginBottom: 16,
  },
  default: {
    backgroundColor: COLORS.white,
    borderWidth: 1,
    borderColor: COLORS.border,
  },
  outlined: {
    backgroundColor: 'transparent',
    borderWidth: 1,
    borderColor: COLORS.border,
  },
  elevated: {
    backgroundColor: COLORS.white,
    shadowColor: COLORS.black,
    shadowOffset: {
      width: 0,
      height: 2,
    },
    shadowOpacity: 0.1,
    shadowRadius: 8,
    elevation: 4,
  },
});

export default Card;
