const symmetricalArray = [
    { id: 1, name: 'Item 1', value: 'A' },
    { id: 2, name: 'Item 2', value: 'B' },
    { id: 3, name: 'Item 3', value: 'C' },
    { id: 4, name: 'Item 4', value: 'C' },
    { id: 5, name: 'Item 5', value: 'B' },
    { id: 6, name: 'Item 6', value: 'A' }
];

console.log(symmetricalArray);
const newArray = [];
for (let i = 0; i < symmetricalArray.length; i++) {
    newArray.push(symmetricalArray[i]);
}   

console.log(newArray);