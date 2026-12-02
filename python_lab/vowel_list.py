word = (input("Enter a word"))
ls=[]
vowels=['a','e','i','o','u']
for i in word:
	if i in vowels:
		ls.append(i)
		
print(ls)
