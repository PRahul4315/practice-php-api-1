var s ="ABCDEFGHI";
var numRows =3;


var convert = function(s, numRows) {
    var row = new Array(numRows).fill("");
    var flag=true;
    var index =-1;

    for (let i = 0; i < s.length; i++) {
        
        if (flag) {
            row[index +=1 ] +=s[i];
        } else {
            
            row[index -=1 ] +=s[i];
        }

        if (index == numRows-1) {
            flag = true;
        } else if(index ==0){
            flag = false;
        }
        
    }

return row;

};

console.log(convert(s,numRows));
