-- Test passwords use bcrypt hashes compatible with PHP password_verify().
INSERT INTO USER (userId,userName,password,firstName,lastName,role) VALUES (1,'bsmith','$2b$12$ZvDwW8fEEbX3M/6cIiqs3.hCimvTwi9E9a4vdQxoNEoLtN9W.vG/i','Bob','Smith','Admin'), (2,'pjones','$2b$12$tdQf/2JuACMqZEsTHW8TBuGt3TmJpJzREHNtcNFd0qKUaCEE/qpmq','Pat','Jones','Customer');
INSERT INTO ACCOUNT (userId,accountType,points) VALUES (1,'Rewards',12000),(2,'Rewards',12000);
INSERT INTO USER (userId,userName,password,firstName,lastName,role) VALUES (3,'hw3customer1','$2b$12$27JApWPt8YplgD4pSjIqc.P36EHU9oUMEDLXlfawbSXf.osRpzp7i','Alicia','Santos','Customer');
INSERT INTO ACCOUNT (userId,accountType,points) VALUES (3,'Rewards',12000);
INSERT INTO USER (userId,userName,password,firstName,lastName,role) VALUES (4,'hw3customer2','$2b$12$fdxucd4br9J1QMzJdnNIoOwIGhmm8WDpdnVLwEWziMEIyDf7jxjvu','Brandon','Lee','Customer');
INSERT INTO ACCOUNT (userId,accountType,points) VALUES (4,'Rewards',9500);
INSERT INTO USER (userId,userName,password,firstName,lastName,role) VALUES (5,'hw3customer3','$2b$12$sCgoRUW6mA3ht5W4io5sB.qLIF16/uXORQqvS4xdqVjbJfLcOIFeW','Chloe','Nguyen','Customer');
INSERT INTO ACCOUNT (userId,accountType,points) VALUES (5,'Rewards',18250);
INSERT INTO USER (userId,userName,password,firstName,lastName,role) VALUES (6,'hw3customer4','$2b$12$xA5qpDCCpirtkYguMP75Q.hl2VKFEO.sS782tyzTrrvDcbnj6Twfm','Daniel','Cruz','Customer');
INSERT INTO ACCOUNT (userId,accountType,points) VALUES (6,'Rewards',21400);
INSERT INTO USER (userId,userName,password,firstName,lastName,role) VALUES (7,'hw3customer5','$2b$12$sHNGsexlT238k2FiaUd0DeRhYC5Ozw8cnjYFhhpN.oAvseBe8Rspy','Erin','Patel','Customer');
INSERT INTO ACCOUNT (userId,accountType,points) VALUES (7,'Rewards',7600);

-- HW3 gift card data
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (1,'Amazon Gift Card','Retail',25.0,10000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (2,'Starbucks Gift Card','Dining',10.0,7500);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (3,'Target Gift Card','Retail',25.0,12000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (4,'AirAsia Travel Voucher','Travel',50.0,22000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (5,'Cinema Gift Card','Entertainment',15.0,8000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (6,'Grab Food Card','Dining',20.0,11000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (7,'Book Club Card','Entertainment',30.0,14000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (8,'Holiday Mall Card','Retail',50.0,20000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (9,'Coffee Bean Pass','Dining',15.0,7800);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (10,'Lazada eGift','Retail',40.0,18000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (11,'Airport Lounge Pass','Travel',60.0,25000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (12,'Movie Night Card','Entertainment',12.0,6200);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (13,'KFC Gift Card','Dining',18.0,9200);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (14,'Petrol Plus Card','Travel',35.0,16000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (15,'GameStop eVoucher','Entertainment',20.0,10500);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (16,'Fashion Avenue Card','Retail',45.0,19000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (17,'Sushi Treat Card','Dining',22.0,12500);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (18,'Train Ticket Voucher','Travel',75.0,32000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (19,'Streaming Bundle','Entertainment',25.0,13000);
INSERT INTO GIFTCARD (cardId,cardName,cardType,cardValue,points) VALUES (20,'Supermarket Reward','Retail',30.0,15000);
